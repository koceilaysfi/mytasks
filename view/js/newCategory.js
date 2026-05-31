"use strict";
const hexInput = $("#color");
const colorPicker = $("#colorPicker");
const swatches = $("input[name='swatch']");

colorPicker.on({
  input: () => {
    swatches.parent().css("scale", "1");
    hexInput.val(colorPicker.val().slice(1));
  },
});

swatches.on({
  input: (e) => {
    swatches.parent().css("scale", "1");
    const element = $(e.target);
    element.parent().css("scale", "1.2");
    hexInput.val(element.val().slice(1));
    colorPicker.val(element.val());
  },
});
