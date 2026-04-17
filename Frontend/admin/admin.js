// function login(e) {
//   e.preventDefault();
//   alert("Login Successful");
//   window.location.href = "dashbord.html";
// }

// // function addCategory() {
// //   let input = document.getElementById("categoryInput");
// //   let value = input.value.trim();

// //   if (value === "") {
// //     alert("Enter category name");
// //     return;
// //   }

// //   let li = document.createElement("li");
// //   li.innerHTML = value + ' <button onclick="deleteItem(this)">Delete</button>';

// //   document.getElementById("categoryList").appendChild(li);

// //   input.value = "";
// // }

// // function deleteItem(btn) {
// //   btn.parentElement.remove();
// // }
// // Load saved categories
// window.onload = function () {
//   let categories = JSON.parse(localStorage.getItem("categories")) || [];

//   categories.forEach(cat => addToList(cat));
// };

// // ➕ Add Category
// function addCategory() {
//   let input = document.getElementById("categoryInput");
//   let value = input.value.trim();

//   if (value === "") {
//     alert("Enter category name");
//     return;
//   }

//   let categories = JSON.parse(localStorage.getItem("categories")) || [];

//   if (categories.includes(value)) {
//     alert("Category already exists");
//     return;
//   }

//   categories.push(value);
//   localStorage.setItem("categories", JSON.stringify(categories));

//   addToList(value);
//   input.value = "";
// }

// // 📂 Add to UI
// function addToList(value) {
//   let li = document.createElement("li");

//   li.innerHTML = `
//     <span>${value}</span>
//     <div>
//       <button onclick="editItem(this)">Edit</button>
//       <button onclick="deleteItem(this)">Delete</button>
//     </div>
//   `;

//   document.getElementById("categoryList").appendChild(li);
// }

// // ❌ Delete
// function deleteItem(btn) {
//   let li = btn.parentElement.parentElement;
//   let text = li.querySelector("span").innerText;

//   li.remove();

//   let categories = JSON.parse(localStorage.getItem("categories")) || [];
//   categories = categories.filter(cat => cat !== text);
//   localStorage.setItem("categories", JSON.stringify(categories));
// }

// // ✏️ Edit
// function editItem(btn) {
//   let li = btn.parentElement.parentElement;
//   let span = li.querySelector("span");

//   let oldValue = span.innerText;
//   let newValue = prompt("Edit category:", oldValue);

//   if (newValue === null || newValue.trim() === "") return;

//   span.innerText = newValue;

//   // Update localStorage
//   let categories = JSON.parse(localStorage.getItem("categories")) || [];
//   let index = categories.indexOf(oldValue);

//   if (index !== -1) {
//     categories[index] = newValue;
//     localStorage.setItem("categories", JSON.stringify(categories));
//   }
// }
// document.querySelector('input[type="file"][accept="video/*"]').addEventListener('change', function(e) {
//   let file = e.target.files[0];
//   let preview = document.getElementById("videoPreview");

//   if (file) {
//     preview.src = URL.createObjectURL(file);
//     preview.style.display = "block";
//   }
// });
 

// document.getElementById("newsForm").addEventListener("submit", function(e) {
//     e.preventDefault();

//     let formData = new FormData(this);

//     let data = {
//     title: formData.get("title"),
//     content: formData.get("content"),
//     category: formData.get("category"), // name भेज रहे हो
//     author: formData.get("author"),
//     image: formData.get("image")
// };

//   fetch("http://127.0.0.1:8000/api/add-news/", {
//         method: "POST",
//         headers: {
//             "Content-Type": "application/json"
//         },
//         body: JSON.stringify(data)
//     })
//     .then(res => res.json())
//     .then(res => {
//         alert("News Added ✅");
//         console.log(res);
//     })
//     .catch(err => console.log(err));
// });

// document.addEventListener("DOMContentLoaded", function () {

//     const form = document.getElementById("newsForm");

//     if (!form) {
//         console.error("Form not found ❌");
//         return;
//     }

//     form.addEventListener("submit", function (e) {
//         e.preventDefault();

//         let formData = new FormData(form);

//         let data = {
//             title: formData.get("title"),
//             content: formData.get("content"),
//             category: formData.get("category"),
//             author: formData.get("author"),
//             image: formData.get("image")
//         };

//         console.log("Sending data:", data);

//         fetch("http://127.0.0.1:8000/api/add-news/", {
//             method: "POST",
//             headers: {
//                 "Content-Type": "application/json"
//             },
//             body: JSON.stringify(data)
//         })
//         .then(response => response.json())
//         .then(result => {
//             alert(result.message || "News Added ✅");
//             form.reset();
//         })
//         .catch(error => {
//             console.error("Error:", error);
//             alert("Something went wrong ❌");
//         });
//     });

// });