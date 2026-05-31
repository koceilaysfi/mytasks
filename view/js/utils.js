"use strict";
//  Crée et retourne une modale de confirmation de suppression sous forme
//  d'overlay jQuery, sans l'injecter dans le DOM. La modale demande à
//  l'utilisateur de confirmer ou d'annuler la suppression d'une tâche.

export function deleteModal(deleteLink, entityName, desc) {
  const overlay = $("<div>");
  overlay.addClass("overlay");

  const deleteContainer = $(`
    <div class="delete-confirmation">
      <h3>
        <i class="fa-solid fa-triangle-exclamation"></i>Supprimer ${entityName} ?
      </h3>
      <p>
        Êtes-vous sûr de vouloir supprimer ${desc} ? Cette action est
        irréversible et toutes les données associées seront perdues.
      </p>
    </div>
  `);

  const cancelBtn = $('<button class="cancel-btn btn">Annuler</button>');
  const deleteBtn = $(
    '<button class="confirmation-btn btn">Supprimer</button>',
  );

  const btnContainer = $("<div>");
  btnContainer.addClass("btn-container");

  btnContainer.append(cancelBtn);
  btnContainer.append(deleteBtn);

  deleteContainer.append(btnContainer);

  overlay.append(deleteContainer);

  deleteBtn.on("click", () => {
    window.location.href = deleteLink;
    overlay.remove();
  });

  cancelBtn.on("click", () => {
    overlay.remove();
  });

  return overlay;
}

export function confiramtionModal(link, title, desc, confirmationMsg) {
  const overlay = $("<div>");
  overlay.addClass("overlay");

  const modal = $(`
    <div class="delete-confirmation">
      <h3>
        <i class="fa-solid fa-triangle-exclamation"></i>${title}
      </h3>
      <p>${desc} </p>
    </div>
  `);

  const cancelBtn = $('<button class="cancel-btn btn">Annuler</button>');
  const confirmationBtn = $(
    `<button class="confirmation-btn btn">${confirmationMsg}</button>`,
  );

  const btnContainer = $("<div>");
  btnContainer.addClass("btn-container");

  btnContainer.append(cancelBtn);
  btnContainer.append(confirmationBtn);

  modal.append(btnContainer);

  overlay.append(modal);

  confirmationBtn.on("click", () => {
    window.location.href = link;
    overlay.remove();
  });

  cancelBtn.on("click", () => {
    overlay.remove();
  });

  return overlay;
}
