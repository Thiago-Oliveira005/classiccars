function deleteVeiculo(id) {
    if (!confirm("Tem certeza que deseja excluir este veículo?")) {
        return;
    }

    fetch(`http://localhost/classiccars/backend/api.php?resource=veiculos&id=${id}`, {
        method: "DELETE"
    })
    .then(response => response.json())
    .then(data => {
        alert(data.message || "Veículo excluído.");

        // Recarrega a página após deletar
        window.location.reload();
    })
    .catch(err => {
        alert("Erro ao excluir o veículo.");
        console.error(err);
    });
}
