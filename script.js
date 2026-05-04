function loadTasks() {
    fetch("tasks.php")
        .then(function (response) { return response.json(); })
        .then(function (tasks) {
            let list = document.getElementById("taskList");
            list.innerHTML = "";

            tasks.forEach(function (task) {
                let li = document.createElement("li");

                // نص المهمة
                let span = document.createElement("span");
                span.textContent = task.task;
                if (task.done == 1) {
                    span.style.textDecoration = "line-through";
                    span.style.color = "gray";
                }

                // زر إنجاز
                let doneBtn = document.createElement("button");
                doneBtn.textContent = "✅";
                doneBtn.onclick = function () { markDone(task.id); };

                // زر حذف
                let deleteBtn = document.createElement("button");
                deleteBtn.textContent = "🗑️";
                deleteBtn.onclick = function () { deleteTask(task.id); };

                li.appendChild(span);
                li.appendChild(doneBtn);
                li.appendChild(deleteBtn);
                list.appendChild(li);
            });
        });
}

// إضافة مهمة
document.getElementById("addBtn").addEventListener("click", function () {
    let input = document.getElementById("taskInput");
    let taskText = input.value;

    if (taskText == "") { alert("اكتب مهمة أولاً!"); return; }

    let formData = new FormData();
    formData.append("task", taskText);

    fetch("tasks.php", { method: "POST", body: formData })
        .then(function (response) { return response.json(); })
        .then(function (result) {
            if (result.success) { input.value = ""; loadTasks(); }
        });
});

// حذف مهمة
function deleteTask(id) {
    let formData = new FormData();
    formData.append("action", "delete");
    formData.append("id", id);

    fetch("tasks.php", { method: "POST", body: formData })
        .then(function (response) { return response.json(); })
        .then(function (result) {
            if (result.success) { loadTasks(); }
        });
}

// تحديد كمنجزة
function markDone(id) {
    let formData = new FormData();
    formData.append("action", "done");
    formData.append("id", id);

    fetch("tasks.php", { method: "POST", body: formData })
        .then(function (response) { return response.json(); })
        .then(function (result) {
            if (result.success) { loadTasks(); }
        });
}

loadTasks();