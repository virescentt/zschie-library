const pbySelect = document.getElementById('idPublishYear');
const selectedYear = pbySelect.dataset.selected; // from data- attr
for(let i = 2026; i > 500; i--){
    const option = document.createElement("option");
    option.value = i;
    option.text = i;
    pbySelect.add(option);

    if (selectedYear && i == selectedYear) {
        option.selected = true;
    }

}