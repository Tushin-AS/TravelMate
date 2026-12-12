let noteCount = Number(getValue("noteCount"));
let noteTable = document.getElementById("noteTable");
let tripRows = document.getElementById("scheduleTable").rows;

function showStatus(index, statusIndex) {
    let option = document.getElementById("status").options[statusIndex];
    let badge = document.getElementById("tripStatus" + index);
    badge.className = "status " + option.value;
    badge.textContent = option.text;
}

function updateStatus(form) {
    let error1 = document.getElementById("error1");
    let error2 = document.getElementById("error2");
    let message = document.getElementById("statusmessage");
    error1.textContent = "";
    error2.textContent = "";
    message.textContent = "";

    if (form.sel_p.value === "") {
        error1.textContent = "Please select a package.";
    }
    if (form.status.value === "") {
        error2.textContent = "Please select a status.";
    }
    if (form.sel_p.value !== "" && form.status.value !== "") {
        let index = form.sel_p.selectedIndex - 1;
        saveValue("status" + index, form.status.selectedIndex);
        showStatus(index, form.status.selectedIndex);
        message.textContent = "Tour status updated.";
    }
    return false;
}

function addNote() {
    let note = prompt("Enter a note");
    if (note && note.trim() !== "") {
        let date = new Date().toLocaleDateString("en-GB", {day: "numeric", month: "short", year: "numeric"});
        saveValue("note" + noteCount, note.trim());
        saveValue("date" + noteCount, date);
        noteCount++;
        saveValue("noteCount", noteCount);
        addRow(noteTable, [note.trim(), date]);
    }
}

for (let i = 0; i < tripRows.length; i++) {
    let statusIndex = getValue("status" + i);
    if (statusIndex) {
        showStatus(i, statusIndex);
    }
}
for (let i = 0; i < noteCount; i++) {
    addRow(noteTable, [getValue("note" + i), getValue("date" + i)]);
}
