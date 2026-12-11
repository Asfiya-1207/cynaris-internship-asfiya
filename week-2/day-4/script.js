const todoForm = document.querySelector("#todo-form");
const taskInput = document.querySelector("#task-input");
const taskList = document.querySelector("#task-list");
const taskCount = document.querySelector("#task-count");
const emptyMessage = document.querySelector("#empty-message");
const progressMessage = document.querySelector("#progress-message");
const clearCompletedButton = document.querySelector("#clear-completed");

const STORAGE_KEY = "week2-day4-tasks";

let tasks = loadTasks();

// Restore saved tasks when the page loads
renderTasks();

// Load tasks safely from localStorage
function loadTasks() {
  try {
    const savedTasks = localStorage.getItem(STORAGE_KEY);
    const parsedTasks = savedTasks ? JSON.parse(savedTasks) : [];

    if (!Array.isArray(parsedTasks)) {
      return [];
    }

    return parsedTasks.filter(
      (task) =>
        task &&
        typeof task.id === "string" &&
        typeof task.text === "string" &&
        typeof task.completed === "boolean",
    );
  } catch (error) {
    console.error("Could not load saved tasks:", error);
    return [];
  }
}

// Save tasks to localStorage
function saveTasks() {
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(tasks));
  } catch (error) {
    console.error("Could not save tasks:", error);
    progressMessage.textContent = "Unable to save tasks in this browser.";
  }
}

// Create a new task
function addTask(text) {
  const task = {
    id: createTaskId(),
    text: text,
    completed: false,
  };

  tasks.push(task);
  saveTasks();
  renderTasks();
}

// Create a unique ID for each task
function createTaskId() {
  if (window.crypto && typeof window.crypto.randomUUID === "function") {
    return window.crypto.randomUUID();
  }

  return `${Date.now()}-${Math.random().toString(36).slice(2)}`;
}

// Render task elements dynamically
function renderTasks() {
  taskList.innerHTML = "";

  tasks.forEach((task) => {
    const listItem = document.createElement("li");
    listItem.classList.add("task-item");
    listItem.dataset.id = task.id;

    if (task.completed) {
      listItem.classList.add("completed");
    }

    const taskText = document.createElement("span");
    taskText.classList.add("task-text");
    taskText.textContent = task.text;

    const completeButton = document.createElement("button");
    completeButton.type = "button";
    completeButton.classList.add("complete-button");
    completeButton.dataset.action = "complete";
    completeButton.textContent = task.completed ? "Undo" : "Complete";
    completeButton.setAttribute(
      "aria-label",
      task.completed
        ? `Mark ${task.text} as incomplete`
        : `Mark ${task.text} as complete`,
    );

    const deleteButton = document.createElement("button");
    deleteButton.type = "button";
    deleteButton.classList.add("delete-button");
    deleteButton.dataset.action = "delete";
    deleteButton.textContent = "Delete";
    deleteButton.setAttribute("aria-label", `Delete ${task.text}`);

    listItem.appendChild(taskText);
    listItem.appendChild(completeButton);
    listItem.appendChild(deleteButton);

    taskList.appendChild(listItem);
  });

  updateSummary();
}

// Update the counter and messages
function updateSummary() {
  const total = tasks.length;
  const completed = tasks.filter((task) => task.completed).length;
  const remaining = total - completed;

  taskCount.textContent = `${total} ${total === 1 ? "task" : "tasks"}`;
  emptyMessage.hidden = total !== 0;

  if (total === 0) {
    progressMessage.textContent = "You've got this!";
  } else if (remaining === 0) {
    progressMessage.textContent = "Amazing! All tasks completed!";
  } else {
    progressMessage.textContent = `${completed} completed · ${remaining} remaining`;
  }
}

// Handle adding tasks
todoForm.addEventListener("submit", (event) => {
  event.preventDefault();

  const text = taskInput.value.trim();

  if (!text) {
    taskInput.focus();
    return;
  }

  addTask(text);
  todoForm.reset();
  taskInput.focus();
});

// Event delegation: handle clicks on all task buttons
taskList.addEventListener("click", (event) => {
  const button = event.target.closest("button[data-action]");

  if (!button || !taskList.contains(button)) {
    return;
  }

  const listItem = button.closest(".task-item");

  if (!listItem) {
    return;
  }

  const taskId = listItem.dataset.id;
  const action = button.dataset.action;

  if (action === "complete") {
    toggleTask(taskId);
  } else if (action === "delete") {
    deleteTask(taskId);
  }
});

// Toggle completed status using classList
function toggleTask(taskId) {
  const task = tasks.find((item) => item.id === taskId);

  if (!task) {
    return;
  }

  task.completed = !task.completed;
  saveTasks();
  renderTasks();
}

// Delete a task using removeChild
function deleteTask(taskId) {
  const task = tasks.find((item) => item.id === taskId);

  if (!task) {
    return;
  }

  const listItem = taskList.querySelector(`[data-id="${CSS.escape(taskId)}"]`);

  if (listItem) {
    taskList.removeChild(listItem);
  }

  tasks = tasks.filter((item) => item.id !== taskId);
  saveTasks();
  renderTasks();
}

// Remove every completed task
clearCompletedButton.addEventListener("click", () => {
  tasks = tasks.filter((task) => !task.completed);
  saveTasks();
  renderTasks();
});
