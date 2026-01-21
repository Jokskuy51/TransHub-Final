const charts = {};

document.querySelectorAll(".predict-form").forEach((form) => {
  form.addEventListener("submit", (e) => {
    e.preventDefault();

    const tanggal = form.querySelector("input[name='tanggal']").value;
    const moda = form.querySelector("select[name='moda']").value;
    const target = form.dataset.target;

    fetch(`api_predict.php?tanggal=${tanggal}&moda=${moda}`)
      .then((res) => res.json())
      .then((data) => {
        if (charts[target]) {
          charts[target].destroy();
        }

        charts[target] = new Chart(document.getElementById(target), {
          type: "bar",
          data: {
            labels: [data.tanggal],
            datasets: [
              {
                label: data.moda,
                data: [data.prediksi_penumpang],
                backgroundColor: "#F97316",
              },
            ],
          },
        });
      });
  });
});
