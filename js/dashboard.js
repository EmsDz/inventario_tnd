
setInterval(() => {
    const now = new Date();
    document.getElementById("fecha-hora").textContent = now.toLocaleString();
}, 1000);

const ctx = document.getElementById('inventoryChart').getContext('2d');
const inventoryChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Enero', 'Febrero', 'Marzo', 'Abril'],
        datasets: [{
            label: 'Productos Añadidos',
            data: [12, 19, 3, 5],
            backgroundColor: '#00c896'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: true },
            title: {
                display: true,
                text: 'Comportamiento de Inventario'
            }
        }
    }
});
