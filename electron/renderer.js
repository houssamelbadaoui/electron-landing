// select the html form
const orderForm = document.getElementById("orderForm");

// form message
const formMessage = document.getElementById("formMessage");

orderForm.addEventListener("submit", async (event) => {
  event.preventDefault();

  const formData = new FormData(orderForm);

  // send data to the backend
  try {
    const response = await fetch("http://localhost:8000/orders.php", {
      method: "POST",
      body: formData,
    });

    const result = await response.json();

    if (!response.ok) {
      throw new Error(result.message || "The request failed.");
    }

    if (result.success) {
      window.location.href = "thanks.html";
    }
  } catch (error) {
    console.error("Order submission error:", error);

    formMessage.textContent =
      error.message || "Something went wrong. Please try again.";

    formMessage.classList.add("text-red-400");
  }
});
