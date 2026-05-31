"use strict";
const eye = $(".eye");

eye.on({
  click: (e) => {
    const element = $(e.target);
    element.toggleClass("fa-eye");
    element.toggleClass("fa-eye-slash");
    const inputElement = $(e.target).closest(".input-container").find("input");
    const crtType = inputElement.attr("type");
    inputElement.attr("type", crtType === "password" ? "text" : "password");
  },
});
