console.log("JavaScript Fundamentals");

// 1. Basic arrow function
const greet = (name) => {
  return `Hello, ${name}!`;
};
console.log(greet("Developer"));

// 2. Arrow function with addition
const add = (a, b) => a + b;
console.log("Sum:", add(10, 20));

// 3. Default parameter
const welcome = (name = "Intern") => {
  return `Welcome, ${name}!`;
};
console.log(welcome());

// 4. Default parameter with calculation
const calculatePrice = (price, tax = 0.1) => {
  return price + price * tax;
};
console.log("Price with tax:", calculatePrice(100));

// 5. Rest operator with numbers
const sumAll = (...numbers) => {
  return numbers.reduce((total, number) => total + number, 0);
};
console.log("Total:", sumAll(10, 20, 30));

// 6. Rest operator with names
const joinNames = (...names) => names.join(", ");
console.log("Names:", joinNames("Asha", "Riya", "Sara"));

// 7. Spread operator with arrays
const numbers = [1, 2, 3];
const moreNumbers = [...numbers, 4, 5];
console.log("Combined array:", moreNumbers);

// 8. Spread operator with objects
const user = { name: "Asha", role: "Intern" };
const updatedUser = { ...user, role: "Developer Intern" };
console.log("Updated user:", updatedUser);

// 9. Map array values
const doubleNumbers = (values) => {
  return values.map((number) => number * 2);
};
console.log("Doubled:", doubleNumbers([1, 2, 3, 4]));

// 10. Filter even numbers
const getEvenNumbers = (values) => {
  return values.filter((number) => number % 2 === 0);
};
console.log("Even numbers:", getEvenNumbers([1, 2, 3, 4, 5, 6]));

console.log("\n--- Promise Example ---");

fetch("https://jsonplaceholder.typicode.com/posts/1")
  .then((response) => {
    if (!response.ok) {
      throw new Error(`HTTP error: ${response.status}`);
    }
    return response.json();
  })
  .then((post) => {
    console.log("Post title:", post.title);
  })
  .catch((error) => {
    console.error("Promise request failed:", error.message);
  });

console.log("\n--- Async/Await Example ---");

const fetchPosts = async () => {
  try {
    const response = await fetch(
      "https://jsonplaceholder.typicode.com/posts?_limit=5",
    );

    if (!response.ok) {
      throw new Error(`HTTP error: ${response.status}`);
    }

    const posts = await response.json();

    console.log("Number of posts received:", posts.length);

    posts.forEach((post) => {
      console.log(`${post.id}. ${post.title}`);
    });
  } catch (error) {
    console.error("Could not fetch posts:", error.message);
  }
};

fetchPosts();
