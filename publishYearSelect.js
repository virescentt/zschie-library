const pbySelect = document.getElementById('idPublishYear');
for(let i = 2026; i > 500; i--){
    const option = document.createElement("option");
    option.value = i;
    option.text = i;
    pbySelect.add(option);
}
document.getElementById('idDescription').textContent = '';