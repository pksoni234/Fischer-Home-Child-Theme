
document.addEventListener('DOMContentLoaded', async () => {
  try {
    const token = await getToken();
    startChat(token);
  } catch (e) {
    document.body.innerHTML = `<div style="color: red; font-family: sans-serif; padding: 1em;">Authentication failed: ${e.message}</div>`;
  }
});

// Define your token logic
async function getToken() {
  return "dummy-token"; // Replace with real logic
}

function startChat(token) {
  console.log("Chat initialized with token:", token);
}
