"use strict";
import { confiramtionModal } from "./utils.js";
const deleteLinks = $(".delete-link");

// évenements
deleteLinks.on({
  click: (e) => {
    e.preventDefault();
    const deleteLink = $(e.target).closest("a").attr("href");
    const overlay = confiramtionModal(
      deleteLink,
      "Supprimer la catégorie ?",
      "Êtes-vous sûr de vouloir supprimer cette catégorie ? Cette action " +
      "est irréversible et toutes les données associées seront perdues.",
      "Supprimer",
    );
    $("body").append(overlay);
  },
});
