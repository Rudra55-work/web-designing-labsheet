function addStudent() {
    let name = document.getElementById("name").value;
    let roll = document.getElementById("roll").value;
    let course = document.getElementById("course").value;

    if (name === "" || roll === "" || course === "") {
        document.getElementById("msg").innerText = "All fields are required!";
        return;
    }

    let table = document.getElementById("studentTable");

    let row = table.insertRow();

    row.insertCell(0).innerText = name;
    row.insertCell(1).innerText = roll;
    row.insertCell(2).innerText = course;

    let actionCell = row.insertCell(3);
    actionCell.innerHTML = '<button class="delete-btn" onclick="deleteStudent(this)">Delete</button>';

    document.getElementById("msg").innerText = "Student Added Successfully!";

    // Clear fields
    document.getElementById("name").value = "";
    document.getElementById("roll").value = "";
    document.getElementById("course").value = "";
}

function deleteStudent(btn) {
    let row = btn.parentNode.parentNode;
    row.remove();
}