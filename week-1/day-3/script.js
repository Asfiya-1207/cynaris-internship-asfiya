"use strict";

// TASK 1: Refactor ES5-style code to ES6+
// ES5: var greet = function(name) {
//   return "Hello " + name;
// };

// ES6+: const, arrow function and template literal
const greet = (name) => `Hello, ${name}!`;

console.log(greet("Intern"));

// Employee dataset
const employees = [
  { id: 1, name: "Aarav", department: "Development", salary: 40000 },
  { id: 2, name: "Priya", department: "Design", salary: 35000 },
  { id: 3, name: "Rahul", department: "Testing", salary: 30000 },
  { id: 4, name: "Ananya", department: "Development", salary: 45000 },
  { id: 5, name: "Kiran", department: "Design", salary: 38000 },
];

// TASK 2: Use filter(), map() and reduce()

// filter(): find employees in Development
const developers = employees.filter(
  (employee) => employee.department === "Development",
);

// map(): get employee names
const employeeNames = employees.map((employee) => employee.name);

// reduce(): calculate total salary
const totalSalary = employees.reduce(
  (total, employee) => total + employee.salary,
  0,
);

console.log("Developers:", developers);
console.log("Employee names:", employeeNames);
console.log("Total salary:", totalSalary);

// TASK 3: Object and array destructuring

// Object destructuring
const { name, department, salary } = employees[0];

console.log(`Employee: ${name}`);
console.log(`Department: ${department}`);
console.log(`Salary: ₹${salary}`);

// Array destructuring
const [firstEmployee, secondEmployee, ...remainingEmployees] = employees;

console.log("First employee:", firstEmployee.name);
console.log("Second employee:", secondEmployee.name);
console.log("Remaining employees:", remainingEmployees);

// TASK 4: Interactive component using event listeners

const searchInput = document.getElementById("searchInput");
const departmentFilter = document.getElementById("departmentFilter");
const resetButton = document.getElementById("resetButton");
const employeeList = document.getElementById("employeeList");
const summary = document.getElementById("summary");
const methodResults = document.getElementById("methodResults");

// Render employee cards dynamically
const renderEmployees = (employeeData) => {
  employeeList.innerHTML = "";

  summary.textContent = `Showing ${employeeData.length} of ${employees.length} employees`;

  if (employeeData.length === 0) {
    employeeList.textContent = "No matching employees found.";
    return;
  }

  employeeData.forEach(({ name, department, salary }) => {
    const card = document.createElement("article");
    card.className = "employee";

    const employeeName = document.createElement("h3");
    employeeName.textContent = name;

    const employeeDepartment = document.createElement("p");
    employeeDepartment.textContent = `Department: ${department}`;

    const employeeSalary = document.createElement("p");
    employeeSalary.textContent = `Salary: ₹${salary.toLocaleString("en-IN")}`;

    card.append(employeeName, employeeDepartment, employeeSalary);
    employeeList.appendChild(card);
  });
};

// Filter employees based on search and department
const applyFilters = () => {
  const searchTerm = searchInput.value.trim().toLowerCase();
  const selectedDepartment = departmentFilter.value;

  const filteredEmployees = employees.filter((employee) => {
    const matchesName = employee.name.toLowerCase().includes(searchTerm);

    const matchesDepartment =
      selectedDepartment === "All" ||
      employee.department === selectedDepartment;

    return matchesName && matchesDepartment;
  });

  renderEmployees(filteredEmployees);
};

// Event listeners
searchInput.addEventListener("input", applyFilters);
departmentFilter.addEventListener("change", applyFilters);

resetButton.addEventListener("click", () => {
  searchInput.value = "";
  departmentFilter.value = "All";
  applyFilters();
});

// Display array-method results
methodResults.textContent =
  `Developers: ${developers.length} | ` +
  `Employee names: ${employeeNames.join(", ")} | ` +
  `Total salary: ₹${totalSalary.toLocaleString("en-IN")}`;

// Initial display
renderEmployees(employees);
