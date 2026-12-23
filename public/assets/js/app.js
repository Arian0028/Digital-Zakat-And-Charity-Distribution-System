document.addEventListener("DOMContentLoaded", () => {
  const search = document.querySelector("#donationSearch");
  const rows = document.querySelector("#donationRows");
  if (!search || !rows) return;
  let timer;
  search.addEventListener("input", () => {
    clearTimeout(timer);
    timer = setTimeout(async () => {
      try {
        const url = new URL("donations_api.php", window.location.href);
        url.searchParams.set("q", search.value);
        const response = await fetch(url, {
          headers: { Accept: "application/json" },
        });
        const result = await response.json();
        if (!result.ok) throw new Error("Could not load donations");
        rows.replaceChildren();
        if (!result.donations.length) {
          const tr = document.createElement("tr"),
            td = document.createElement("td");
          td.colSpan = 6;
          td.className = "empty";
          td.textContent = "No donation records found.";
          tr.append(td);
          rows.append(tr);
          return;
        }
        result.donations.forEach((d) => {
          const tr = document.createElement("tr");
          const values = [
            d.category + (d.reference ? " · " + d.reference : ""),
            "৳" + Number(d.amount).toFixed(2),
            d.payment_method,
            new Date(d.created_at.replace(" ", "T")).toLocaleDateString(),
            d.status,
          ];
          values.forEach((v, i) => {
            const td = document.createElement("td");
            td.textContent = v;
            if (i === 4) {
              const badge = document.createElement("span");
              badge.className = "status " + String(d.status).toLowerCase();
              badge.textContent = d.status;
              td.replaceChildren(badge);
            }
            tr.append(td);
          });
          const action = document.createElement("td");
          action.textContent =
            d.status === "Pending" ? "Use page buttons to edit/delete" : "—";
          tr.append(action);
          rows.append(tr);
        });
      } catch (e) {
        console.error(e);
      }
    }, 250);
  });
});
