async function saveResultToServer(payload) {
  if (!window.IS_AUTH) return;

  try {
    const token = document
      .querySelector('meta[name="csrf-token"]')
      .getAttribute('content');

    await fetch(window.RESULTS_STORE_URL, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": token,
        "Accept": "application/json",
      },
      body: JSON.stringify(payload),
    });
  } catch (e) {
    console.log("saveResultToServer error", e);
  }
}
