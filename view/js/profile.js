"use strict";
import { confiramtionModal } from "./utils.js";
const deleteLinks = $(".delete-link");

// évenements
deleteLinks.on({
  click: (e) => {
    e.preventDefault();    
    const deleteLink = $(e.target).attr("href");
    const overlay = confiramtionModal(
      deleteLink,
      "Supprimer le compte ?",
      "Êtes-vous sûr de vouloir supprimer votre compte ? Cette action " +
        "est irréversible et toutes les données associées seront perdues.",
      "Supprimer",
    );
    $("body").append(overlay);
  },
});
