const textarea = document.getElementById("content");
const counter = document.getElementById("charCount");

textarea.addEventListener("input", () => {
    counter.textContent = textarea.value.length + " characters";
});

document.getElementById("noticeForm").addEventListener("submit", e => {
    e.preventDefault();
    alert("Notice published successfully!");
});
const uploadBox = document.getElementById("uploadBox");
const fileInput = document.getElementById("fileInput");
const fileList = document.getElementById("fileList");

uploadBox.addEventListener("click", () => fileInput.click());

uploadBox.addEventListener("dragover", e => {
    e.preventDefault();
    uploadBox.style.borderColor = "#fca311";
});

uploadBox.addEventListener("dragleave", () => {
    uploadBox.style.borderColor = "#dbe1f0";
});

uploadBox.addEventListener("drop", e => {
    e.preventDefault();
    uploadBox.style.borderColor = "#dbe1f0";
    handleFiles(e.dataTransfer.files);
});

fileInput.addEventListener("change", () => {
    handleFiles(fileInput.files);
});

function handleFiles(files) {
    fileList.innerHTML = "";
    [...files].forEach(file => {
        const li = document.createElement("li");
        li.textContent = "📄 " + file.name;
        fileList.appendChild(li);
    });
}
