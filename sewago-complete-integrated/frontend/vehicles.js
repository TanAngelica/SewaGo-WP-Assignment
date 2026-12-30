// Offers the vehicles in the database as choices and sets the matching type.
document.addEventListener("DOMContentLoaded", async () => {
    const input = document.querySelector('[name="vehicleModel"]');
    if (!input) return;
    const cars = await (await fetch("../backend/api/vehicles.php")).json();
    const list = document.createElement("datalist");
    list.id = "vehicleList";
    cars.forEach(c => list.appendChild(new Option(c.model)));
    document.body.appendChild(list);
    input.setAttribute("list", list.id);
    input.addEventListener("input", () => {
        const car = cars.find(c => c.model === input.value);
        if (car) input.form.elements.vehicleType.value = car.type;
    });
});
