"use strict";
import { confiramtionModal } from "./utils.js";

//  constantes
const MAX_TASKS_PER_PAGE = 100;
const MIN_TASKS_PER_PAGE = 1;

const statusLabel = ["À FAIRE", "EN COURS", "TERMINÉE"];
const statusColor = ["#fb8c00", "#1e88e5", "#43a047"];
const priorityLabel = ["BASSE", "MOYENNE", "HAUTE"];
const priorityColor = ["#78909c", "#fb8c00", "#e53935"];

// données
const allTasks = [...window.data.tasks].reverse();
let showedTasks = [...allTasks];

const categoriesIds = window.data.categories.map((categorie) => {
  return categorie["CATEGORIE_ID"];
});

const tasksSoonNmemb = allTasks.filter((task) => {
  let today = new Date();
  today = today.setHours(0, 0, 0, 0);
  let taskDate = new Date(task["DATE_LIMITE"]);
  taskDate = taskDate.setHours(0, 0, 0, 0);
  const in24h = 24 * 60 * 60 * 1000;
  return task["STATUS"] !== 2 && today + in24h >= taskDate;
}).length;

// sélecteurs
const searchInput = $(".search-input");
const statusInput = $("#status");
const categoryInput = $("#category");
const priorityInput = $("#priority");
const dateInput = $("#date");

const currentPage = $(".current-page");
const nextBtn = $(".next-btn");
const previousBtn = $(".previous-btn");
const maxTasksInput = $("#max-tasks");

const sortBtns = $(".sort");
const resetBtn = $(".reset-sorts");

// fonctions sessionStorage
function getSessionState() {
  return {
    currentPageNumber:
      parseInt(sessionStorage.getItem("currentPageNumber")) || 1,
    nmembTaskPerPage:
      parseInt(sessionStorage.getItem("nmembTaskPerPage")) ||
      parseInt(maxTasksInput.val()),
    field: sessionStorage.getItem("field") || "",
    direction: sessionStorage.getItem("direction") || "",
  };
}

function setSessionState(updates) {
  Object.entries(updates).forEach(([key, value]) => {
    sessionStorage.setItem(key, value);
  });
}

// state (pagination, tri)
let { currentPageNumber, nmembTaskPerPage, field, direction } =
  getSessionState();

// affichage

/**
 * Affiche une notification dynamique dans la page indiquant le nombre de
 * tâches qui arrivent à échéance.
 */
function showNotification(nmembTasks) {
  const container = $("<div>");
  container.addClass("notification-container");
  container.html('<i class="fa-solid fa-clock"></i>');
  const text = $(`<p>${nmembTasks} tâche(s) arrivent à échéance...</p>`);
  container.append(text);
  $(".container").prepend(container);
}

/**
 * Affiche un message si aucune tâche
 */
function showNotFoundTasks() {
  $("tbody").html(`
    <tr class="not-found-tasks">
    <td colspan="6">Aucun résultat pour ces critères.</td>
    </tr>
    `);
  console.log($("tbody").html());
}

/**
 * Affiche les tâches avec pagination
 */
function showTasks(tasks, nmemb, firstTaskIndex) {
  const sorted = [...tasks];
  sortTasks(sorted, field, direction);
  const tasksToShow = sorted.slice(firstTaskIndex, firstTaskIndex + nmemb);
  const tbody = $("tbody");
  tbody.html("");
  tasksToShow.forEach((task) => {
    const tr = $("<tr>");
    const arrayTask = Object.entries(task);
    arrayTask.shift();
    arrayTask.forEach(([key, value]) => {
      const td = $("<td>");
      switch (key) {
        case "TITRE":
        case "DATE_LIMITE":
          td.text(value);
          break;
        case "CATEGORIE_ID":
          const cat = window.data.categories.find(
            (categorie) => categorie["CATEGORIE_ID"] === value,
          );

          td.text(cat["TITRE"]);
          td.css("color", "#" + cat["COULEUR"]);
          break;
        case "DESCRIPTION":
          td.text(value);
          td.addClass("description-col");
          break;
        case "STATUS":
          td.text(statusLabel[parseInt(value)]);
          td.css("color", statusColor[parseInt(value)]);
          break;
        case "PRIORITE":
          td.text(priorityLabel[parseInt(value)]);
          td.css("color", priorityColor[parseInt(value)]);
          break;
      }
      tr.append(td);
    });
    const td = $("<td>");
    td.addClass("action-col");
    const editLink = $("<a>");
    editLink.attr("href", `index.php?url=home/update/${task["TACHE_ID"]}`);
    editLink.html('<i class="fa-solid fa-pen-to-square"></i>');
    td.append(editLink);
    const deleteLink = $("<a>");
    deleteLink.attr("href", `index.php?url=home/delete/${task["TACHE_ID"]}`);
    deleteLink.addClass("delete-link");
    deleteLink.html(
      `<i id="${task["TACHE_ID"]}" class="fa-solid fa-trash"></i>`,
    );
    deleteLink.on({
      click: (e) => {
        e.preventDefault();
        const overlay = confiramtionModal(
          `index.php?url=home/delete/${task["TACHE_ID"]}`,
          "Supprimer la tâche ?",
          "Êtes-vous sûr de vouloir supprimer cette tâche ? Cette action " +
            "est irréversible et toutes les données associées seront perdues.",
          "Supprimer",
        );
        $("body").append(overlay);
      },
    });
    td.append(deleteLink);
    tr.append(td);
    tbody.append(tr);
  });
}

// filtres

function searchFilter(task, target) {
  return target === ""
    ? true
    : task["TITRE"].toLowerCase().startsWith(target.toLowerCase());
}

function statusFilter(task, status) {
  return ![0, 1, 2].includes(parseInt(status))
    ? true
    : parseInt(task["STATUS"]) === parseInt(status);
}

function categoryFilter(task, categoryId) {
  return !categoriesIds.includes(parseInt(categoryId))
    ? true
    : parseInt(task["CATEGORIE_ID"]) === parseInt(categoryId);
}

function priorityFilter(task, priority) {
  return ![0, 1, 2].includes(parseInt(priority))
    ? true
    : parseInt(task["PRIORITE"]) === parseInt(priority);
}

function dateFilter(task, date) {
  const targetDate = new Date(date);
  const d = new Date(task["DATE_LIMITE"]);
  return date === "" || !/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/.test(date)
    ? true
    : d.getTime() <= targetDate.getTime();
}

/**
 * Récupère les valeurs actuelles des filtres dans l'interface
 */
function getFilters() {
  return {
    search: searchInput.val(),
    status: statusInput.val(),
    category: categoryInput.val(),
    priority: priorityInput.val(),
    date: dateInput.val(),
  };
}

/**
 * Applique tous les filtres à une liste de tâches
 */
function applyFilters(tasks, { search, status, category, priority, date }) {
  return tasks.filter(
    (task) =>
      searchFilter(task, search) &&
      statusFilter(task, status) &&
      categoryFilter(task, category) &&
      priorityFilter(task, priority) &&
      dateFilter(task, date),
  );
}

/**
 * Gère l'application des filtres et met à jour l'affichage
 */
function onFilter() {
  const filters = getFilters();
  showedTasks = applyFilters([...allTasks], filters);
  currentPageNumber = 1;
  setSessionState({ currentPageNumber });
  if (showedTasks.length > 0) {
    showTasks(showedTasks, nmembTaskPerPage, currentPageNumber - 1);
  } else {
    showNotFoundTasks();
  }
  showPagesHandler();
}

// pagination
/**
 * Met à jour l'affichage de la pagination (numéro de page et boutons)
 */
function showPagesHandler() {
  currentPage.text(currentPageNumber);
  previousBtn.prop("disabled", currentPageNumber === 1);
  nextBtn.prop(
    "disabled",
    currentPageNumber >= showedTasks.length / nmembTaskPerPage,
  );
  maxTasksInput.val(nmembTaskPerPage);
}

// tri

function sortTasks(tasks, field, direction) {
  const coeff = direction === "up" ? 1 : direction === "down" ? -1 : 0;
  let compar;
  switch (field) {
    case "title":
      compar = (task1, task2) => {
        const title1 = task1["TITRE"].toLowerCase();
        const title2 = task2["TITRE"].toLowerCase();
        return coeff * title1.localeCompare(title2);
      };
      break;
    case "category":
      compar = (task1, task2) => {
        const title1 = window.data.categories
          .find((cat) => cat["CATEGORIE_ID"] === task1["CATEGORIE_ID"])
          ["TITRE"].toLowerCase();
        const title2 = window.data.categories
          .find((cat) => cat["CATEGORIE_ID"] === task2["CATEGORIE_ID"])
          ["TITRE"].toLowerCase();
        return coeff * title1.localeCompare(title2);
      };
      break;
    case "status":
      compar = (task1, task2) => coeff * (task1["STATUS"] - task2["STATUS"]);
      break;
    case "priority":
      compar = (task1, task2) =>
        coeff * (task1["PRIORITE"] - task2["PRIORITE"]);
      break;
    case "date":
      compar = (task1, task2) => {
        const date1 = new Date(task1["DATE_LIMITE"]);
        const date2 = new Date(task2["DATE_LIMITE"]);
        return coeff * (date1.getTime() - date2.getTime());
      };
      break;

    default:
      compar = (task1, task2) => 0;
  }
  tasks.sort(compar);
}

// évenements

searchInput.on({
  input: (e) => {
    e.preventDefault();
    onFilter();
  },
});
statusInput.on({
  change: onFilter,
});
categoryInput.on({
  change: onFilter,
});
priorityInput.on({
  change: onFilter,
});
dateInput.on({
  change: onFilter,
});

nextBtn.on({
  click: () => {
    if (currentPageNumber >= Math.ceil(showedTasks.length / nmembTaskPerPage)) {
      return;
    }
    ++currentPageNumber;
    setSessionState({ currentPageNumber });
    showTasks(
      showedTasks,
      nmembTaskPerPage,
      (currentPageNumber - 1) * nmembTaskPerPage,
    );
    showPagesHandler();
  },
});
previousBtn.on({
  click: () => {
    if (currentPageNumber === 1) {
      return;
    }
    --currentPageNumber;
    setSessionState({ currentPageNumber });
    showTasks(
      showedTasks,
      nmembTaskPerPage,
      (currentPageNumber - 1) * nmembTaskPerPage,
    );
    showPagesHandler();
  },
});

maxTasksInput.on({
  input: (e) => {
    const value = e.target.value;
    if (
      value === "" ||
      parseInt(value) > MAX_TASKS_PER_PAGE ||
      parseInt(value) < MIN_TASKS_PER_PAGE
    ) {
      return;
    }
    nmembTaskPerPage = parseInt(value);
    while (
      currentPageNumber > 1 &&
      showedTasks[(currentPageNumber - 1) * nmembTaskPerPage] === undefined
    ) {
      --currentPageNumber;
    }
    setSessionState({ nmembTaskPerPage, currentPageNumber });
    showTasks(
      showedTasks,
      nmembTaskPerPage,
      (currentPageNumber - 1) * nmembTaskPerPage,
    );
    showPagesHandler();
  },
});

sortBtns.on({
  click: (e) => {
    const element = $(e.target);
    const value = element.data().value;
    switch (value) {
      case "title-up":
        field = "title";
        direction = "up";
        break;
      case "title-down":
        field = "title";
        direction = "down";
        break;
      case "status-up":
        field = "status";
        direction = "up";
        break;
      case "status-down":
        field = "status";
        direction = "down";
        break;
      case "priority-up":
        field = "priority";
        direction = "up";
        break;
      case "priority-down":
        field = "priority";
        direction = "down";
        break;
      case "date-up":
        field = "date";
        direction = "up";
        break;
      case "date-down":
        field = "date";
        direction = "down";
        break;
      case "category-up":
        field = "category";
        direction = "up";
        break;
      case "category-down":
        field = "category";
        direction = "down";
        break;
    }
    currentPageNumber = 1;
    setSessionState({ field, direction, currentPageNumber });
    showTasks(
      showedTasks,
      nmembTaskPerPage,
      (currentPageNumber - 1) * nmembTaskPerPage,
    );
    showPagesHandler();
  },
});

resetBtn.on({
  click: () => {
    field = "";
    direction = "";
    setSessionState({ field, direction });
    onFilter();
  },
});

// initialisation
if (tasksSoonNmemb > 0) {
  showNotification(tasksSoonNmemb);
}
showTasks(allTasks, nmembTaskPerPage, 0);
showPagesHandler();
