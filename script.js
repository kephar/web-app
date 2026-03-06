const dropArea = document.getElementById("dropArea");
const fileInput = document.getElementById("fileInput");
const preview = document.getElementById("filePreview");

/* click to choose */

dropArea.addEventListener("click", () => {
fileInput.click();
});

/* file selected */

fileInput.addEventListener("change", () => {
preview.innerHTML = "Selected file: " + fileInput.files[0].name;
});

/* drag events */

dropArea.addEventListener("dragover", (e) => {
e.preventDefault();
dropArea.classList.add("dragover");
});

dropArea.addEventListener("dragleave", () => {
dropArea.classList.remove("dragover");
});

dropArea.addEventListener("drop", (e) => {
e.preventDefault();
dropArea.classList.remove("dragover");

fileInput.files = e.dataTransfer.files;

preview.innerHTML = "Selected file: " + fileInput.files[0].name;

});

let form = document.getElementById("uploadForm");

form.addEventListener("submit", function(){

setTimeout(function(){

form.reset();

alert("Upload successful!");

},500);

});