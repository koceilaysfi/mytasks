"use strict";
import { confiramtionModal } from "./utils.js";
const logoutLinks = $(".logout-link");

// évenements
logoutLinks.on({
  click: (e) => {
    e.preventDefault();
    const logoutLink = $(e.target).attr("href");    
    const overlay = confiramtionModal(
      logoutLink,
      "Se déconnecter maintenant ?",
      "Votre session sera fermée sur cet appareil.",
      "Se déconnecter",
    );
    $("body").append(overlay);
  },
});
