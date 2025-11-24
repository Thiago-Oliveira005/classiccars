[]
const action = window.VEICULO_ACTION;   
const veiculoId = window.VEICULO_ID;    

document.getElementById("form_veiculo").addEventListener("submit", async function(e) {
    e.preventDefault();

    // Coleta os dados do formulário
    const payload = {
        veiculo: document.getElementById("veiculo").value,
        modelo: document.getElementById("modelo").value,
        ano: document.getElementById("ano").value,
        valor: document.getElementById("valor").value
    };

    // Define URL e método
    let url = "http://localhost/classiccars/backend/api.php?resource=veiculos";
    let method = "POST";

    if (action === "editar") {
        method = "PUT";
        url += `&id=${veiculoId}`;
    }

    try {
        const response = await fetch(url, {
            method,
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(payload)
        });

        const result = await response.json();

        // Mostra mensagem no modal
        document.getElementById("modalMessage").innerText = result.message;
        document.getElementById("modalOverlay").style.display = "flex";

    } catch (error) {
        document.getElementById("modalMessage").innerText =
            action === "editar"
                ? "Erro ao atualizar veículo."
                : "Erro ao cadastrar veículo.";

        document.getElementById("modalOverlay").style.display = "flex";
    }
});

//  Botão OK do modal leva de volta ao catálogo
document.getElementById("btnModalOK").addEventListener("click", function() {
    window.location.href = "http://localhost/classiccars/catalogo.php";
});
