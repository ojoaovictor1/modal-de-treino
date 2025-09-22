<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Modal com Soma de Itens</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Botão para abrir o modal -->
<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalItens">
  Abrir Lista de Itens
</button>

<!-- Modal -->
<div class="modal fade" id="modalItens" tabindex="-1" aria-labelledby="modalItensLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
    
      <div class="modal-header">
        <h5 class="modal-title" id="modalItensLabel">Escolha a quantidade</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      
      <div class="modal-body">
        <form id="form-itens">
          <!-- Item 1 -->
          <div class="row mb-2">
            <div class="col-8">Água Mineral</div>
            <div class="col-4">
              <input type="number" class="form-control item-quantidade" min="0" value="0">
            </div>
          </div>

          <!-- Item 2 -->
          <div class="row mb-2">
            <div class="col-8">Refrigerante</div>
            <div class="col-4">
              <input type="number" class="form-control item-quantidade" min="0" value="0">
            </div>
          </div>

          <!-- Item 3 -->
          <div class="row mb-2">
            <div class="col-8">Chocolate</div>
            <div class="col-4">
              <input type="number" class="form-control item-quantidade" min="0" value="0">
            </div>
          </div>
        </form>

        <hr>
        <div>
          <strong>Total de itens:</strong> <span id="total-itens">0</span>
        </div>
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>
      
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Função para calcular total em tempo real
  function atualizarTotalItens() {
    let total = 0;

    // Seleciona todos os inputs com a classe item-quantidade
    const inputs = document.querySelectorAll('.item-quantidade');

    inputs.forEach(input => {
      const quantidade = parseInt(input.value) || 0;
      total += quantidade;
    });

    // Atualiza o span com o total
    document.getElementById('total-itens').textContent = total;
  }

  // Adiciona o evento 'input' em todos os campos
  document.querySelectorAll('.item-quantidade').forEach(input => {
    input.addEventListener('input', atualizarTotalItens);
  });

  // Também atualiza quando o modal for reaberto (resetar o total se quiser)
  document.getElementById('modalItens').addEventListener('show.bs.modal', () => {
    atualizarTotalItens();
  });
</script>

</body>
</html>
