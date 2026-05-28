@extends('layouts.app')

@section('title', 'Gestão de Produtos')

@section('content')
    <div class="container-fluid px-4 py-4">
        <div class="row mb-4">
            <div class="col">
                <h2 class="fw-bold mb-0">Gestão de Inventário</h2>
            </div>
            <div class="col-md-4">
                <div class="input-group">
                    <input type="text" class="form-control" id="searchProducts" placeholder="🔍 Pesquisar produtos...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="filterCategory">
                    <option value="">Todas as Categorias</option>
                    <option value="Alimentos">Alimentos</option>
                    <option value="Bebidas">Bebidas</option>
                    <option value="Limpeza">Limpeza</option>
                    <option value="Higiene">Higiene</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="filterStatus">
                    <option value="">Todos os Status</option>
                    <option value="ok">Estoque OK</option>
                    <option value="low">Estoque Baixo</option>
                    <option value="out">Sem Estoque</option>
                </select>
            </div>
        </div>

        <!-- ALERTAS DE ESTOQUE -->
        @php
            $lowStockProducts = $products->where('quantity', '<=', 10)->where('quantity', '>', 0);
            $outOfStockProducts = $products->where('quantity', '=', 0);
        @endphp

        @if($lowStockProducts->count() > 0)
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Atenção:</strong> {{ $lowStockProducts->count() }} produto(s) com estoque baixo (≤10 unidades)
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($outOfStockProducts->count() > 0)
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-times-circle me-2"></i>
                <strong>Produto(s) esgotado(s):</strong> {{ $outOfStockProducts->count() }} produto(s) sem estoque
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- MENSAGENS DE SUCESSO -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="font-size: 13px;">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- MENSAGENS DE ERRO -->
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="font-size: 13px;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-4">
            <!-- FORMULÁRIO DE NOVO PRODUTO -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="text-info mb-0"><i class="fas fa-plus-circle me-2"></i>Novo Item</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('produtos.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nome do Produto</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       name="name" placeholder="Ex: Arroz Integral 1kg" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Categoria</label>
                                <select class="form-select @error('category') is-invalid @enderror" 
                                        name="category" required>
                                    <option selected disabled>Escolha...</option>
                                    <option value="Alimentos" {{ old('category') == 'Alimentos' ? 'selected' : '' }}>Alimentos</option>
                                    <option value="Bebidas" {{ old('category') == 'Bebidas' ? 'selected' : '' }}>Bebidas</option>
                                    <option value="Limpeza" {{ old('category') == 'Limpeza' ? 'selected' : '' }}>Limpeza</option>
                                    <option value="Higiene" {{ old('category') == 'Higiene' ? 'selected' : '' }}>Higiene</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Preço Unitário (R$)</label>
                                <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                       name="price" placeholder="0.00" step="0.01" min="0" value="{{ old('price') }}" required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Quantidade em Estoque</label>
                                <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                       name="quantity" placeholder="0" min="0" value="{{ old('quantity') }}" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-info text-white w-100 fw-bold py-2 shadow-sm">
                                ADICIONAR AO ESTOQUE
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- LISTA DE PRODUTOS -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Produtos Cadastrados ({{ count($products) }})</h5>
                        <div class="d-flex gap-2">
                            <span class="badge bg-success">{{ $products->where('quantity', '>', 10)->count() }} OK</span>
                            <span class="badge bg-warning">{{ $lowStockProducts->count() }} Baixo</span>
                            <span class="badge bg-danger">{{ $outOfStockProducts->count() }} Esgotado</span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>PRODUTO</th>
                                        <th>CATEGORIA</th>
                                        <th>PREÇO</th>
                                        <th>ESTOQUE</th>
                                        <th>STATUS</th>
                                        <th class="text-end">AÇÕES</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($products as $product)
                                        <tr class="{{ $product->quantity == 0 ? 'table-danger' : ($product->quantity <= 10 ? 'table-warning' : '') }}">
                                            <td class="fw-bold">{{ $product->name }}</td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $product->category }}</span>
                                            </td>
                                            <td>R$ {{ number_format($product->price, 2, ',', '.') }}</td>
                                            <td>
                                                <span class="fw-bold {{ $product->quantity <= 10 ? 'text-warning' : 'text-success' }}">
                                                    {{ $product->quantity }}
                                                </span>
                                            </td>
                                            <td>
                                                @if ($product->quantity > 10)
                                                    <span class="badge-status status-ok"><i class="fas fa-check me-1"></i>Completo</span>
                                                @elseif ($product->quantity > 0)
                                                    <span class="badge-status status-low"><i class="fas fa-exclamation-triangle me-1"></i> Repor Agora</span>
                                                @else
                                                    <span class="badge-status status-low"><i class="fas fa-exclamation-circle me-1"></i> Sem Estoque</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <button type="button" class="btn btn-sm btn-outline-info me-1 btn-edit"
                                                        data-product-id="{{ $product->id }}"
                                                        data-product-name="{{ $product->name }}"
                                                        data-product-category="{{ $product->category }}"
                                                        data-product-price="{{ $product->price }}"
                                                        data-product-quantity="{{ $product->quantity }}"
                                                        data-bs-toggle="modal" data-bs-target="#editModal">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger btn-delete"
                                                        data-product-id="{{ $product->id }}"
                                                        data-product-name="{{ $product->name }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-5">
                                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                                <br>Nenhum produto cadastrado. Adicione um novo item!
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL GENÉRICO PARA EDITAR PRODUTO -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="background-color: var(--bg-dark); border: 1px solid var(--text-muted);">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title">Editar Produto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="editProductForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nome do Produto</label>
                                    <input type="text" class="form-control" id="editProductName" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Categoria</label>
                                    <select class="form-select" id="editProductCategory" name="category" required>
                                        <option value="Alimentos">Alimentos</option>
                                        <option value="Bebidas">Bebidas</option>
                                        <option value="Limpeza">Limpeza</option>
                                        <option value="Higiene">Higiene</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Preço Unitário (R$)</label>
                                    <input type="number" class="form-control" id="editProductPrice" name="price" step="0.01" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Quantidade em Estoque</label>
                                    <input type="number" class="form-control" id="editProductQuantity" name="quantity" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-info text-white">Salvar Mudanças</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Função de filtro e pesquisa
            function filterProducts() {
                const searchTerm = document.getElementById('searchProducts').value.toLowerCase();
                const categoryFilter = document.getElementById('filterCategory').value;
                const statusFilter = document.getElementById('filterStatus').value;
                const rows = document.querySelectorAll('tbody tr');

                rows.forEach(row => {
                    const productName = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
                    const category = row.querySelector('td:nth-child(2)').textContent;
                    const quantity = parseInt(row.querySelector('td:nth-child(4)').textContent);
                    
                    let status = quantity > 10 ? 'ok' : (quantity > 0 ? 'low' : 'out');
                    
                    let show = true;

                    // Filtro por pesquisa
                    if (searchTerm && !productName.includes(searchTerm)) {
                        show = false;
                    }

                    // Filtro por categoria
                    if (categoryFilter && !category.includes(categoryFilter)) {
                        show = false;
                    }

                    // Filtro por status
                    if (statusFilter && status !== statusFilter) {
                        show = false;
                    }

                    row.style.display = show ? '' : 'none';
                });
            }

            // Event listeners para filtros
            document.getElementById('searchProducts').addEventListener('keyup', filterProducts);
            document.getElementById('filterCategory').addEventListener('change', filterProducts);
            document.getElementById('filterStatus').addEventListener('change', filterProducts);

            // Preencher modal ao clicar em editar
            document.querySelectorAll('.btn-edit').forEach(btn => {
                btn.addEventListener('click', function() {
                    const productId = this.dataset.productId;
                    const productName = this.dataset.productName;
                    const productCategory = this.dataset.productCategory;
                    const productPrice = this.dataset.productPrice;
                    const productQuantity = this.dataset.productQuantity;

                    console.log('Botão clicado - productId:', productId, 'tipo:', typeof productId);
                    console.log('Editando produto:', { productId, productName, productCategory, productPrice, productQuantity });

                    const nameInput = document.getElementById('editProductName');
                    const categoryInput = document.getElementById('editProductCategory');
                    const priceInput = document.getElementById('editProductPrice');
                    const quantityInput = document.getElementById('editProductQuantity');
                    const form = document.getElementById('editProductForm');

                    if (!form) {
                        console.error('Formulário de edição não encontrado.');
                        return;
                    }

                    if (!productId) {
                        console.error('ID do produto inválido no botão de edição.', this);
                        return;
                    }

                    if (nameInput) nameInput.value = productName || '';
                    if (categoryInput) categoryInput.value = productCategory || '';
                    if (priceInput) priceInput.value = productPrice || '';
                    if (quantityInput) quantityInput.value = productQuantity || '';

                    form.action = `/produtos/${encodeURIComponent(productId)}`;
                    console.log('Ação do formulário definida para:', form.action);
                });
            });

            // Manipular submissão do formulário de edição
            document.getElementById('editProductForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(this);
                const action = this.action.replace(/\/+$/, '');
                const productId = action.split('/').pop();
                formData.append('_method', 'PUT');

                if (!productId || isNaN(productId)) {
                    console.error('ID do produto inválido ao enviar edição.', { action: this.action, productId });
                    showAlert('Erro interno ao atualizar produto.', 'danger');
                    return;
                }

                console.log('Enviando atualização para produto ID:', productId);
                console.log('Dados do formulário:', Object.fromEntries(formData));

                fetch(action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Resposta do servidor:', data);

                    if (data.success) {
                        // Fechar modal
                        const modal = bootstrap.Modal.getInstance(document.getElementById('editModal'));
                        modal.hide();

                        // Atualizar a linha na tabela
                        updateProductRow(productId, data.product);

                        // Mostrar mensagem de sucesso
                        showAlert('Produto atualizado com sucesso!', 'success');

                        // Atualizar filtros se necessário
                        filterProducts();
                    } else {
                        showAlert('Erro ao atualizar produto.', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    showAlert('Erro ao atualizar produto.', 'danger');
                });
            });

            // Manipular exclusão de produtos
            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', function() {
                    const productId = this.getAttribute('data-product-id');
                    const productName = this.getAttribute('data-product-name');

                    if (confirm(`Tem certeza que deseja deletar "${productName}"?`)) {
                        deleteProduct(productId);
                    }
                });
            });

            // Função para deletar produto via AJAX
            function deleteProduct(productId) {
                fetch(`/produtos/${productId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remover linha da tabela
                        const row = document.querySelector(`button.btn-delete[data-product-id="${productId}"]`)?.closest('tr') || document.querySelector(`button.btn-edit[data-product-id="${productId}"]`)?.closest('tr');
                        if (row) {
                            row.remove();
                        } else {
                            console.warn('Linha para exclusão não encontrada:', productId);
                        }

                        // Atualizar contador de produtos
                        updateProductCount();

                        // Mostrar mensagem de sucesso
                        showAlert(data.message || 'Produto deletado com sucesso!', 'success');
                    } else {
                        showAlert('Erro ao deletar produto.', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    showAlert('Erro ao deletar produto.', 'danger');
                });
            }

            // Função para atualizar linha do produto na tabela
            function updateProductRow(productId, product) {
                console.log('Atualizando produto ID:', productId, 'com dados:', product);

                // Encontrar a linha usando o data-product-id
                const row = document.querySelector(`button.btn-edit[data-product-id="${productId}"]`)?.closest('tr');
                if (!row) {
                    console.error('Linha não encontrada para produto ID:', productId);
                    return;
                }

                console.log('Linha encontrada:', row);

                // Obter todas as células da linha
                const cells = row.querySelectorAll('td');
                console.log('Células encontradas:', cells.length);

                if (cells.length >= 5) {
                    // Atualizar nome (célula 0)
                    cells[0].textContent = product.name;
                    console.log('Nome atualizado para:', product.name);

                    // Atualizar categoria (célula 1)
                    const categoryBadge = cells[1].querySelector('.badge');
                    if (categoryBadge) {
                        categoryBadge.textContent = product.category;
                        console.log('Categoria atualizada para:', product.category);
                    }

                    // Atualizar preço (célula 2)
                    cells[2].textContent = 'R$ ' + parseFloat(product.price).toLocaleString('pt-BR', {minimumFractionDigits: 2});
                    console.log('Preço atualizado para:', product.price);

                    // Atualizar quantidade (célula 3)
                    const quantitySpan = cells[3].querySelector('span');
                    if (quantitySpan) {
                        quantitySpan.textContent = product.quantity;
                        quantitySpan.className = 'fw-bold ' + (product.quantity <= 10 ? 'text-warning' : 'text-success');
                        console.log('Quantidade atualizada para:', product.quantity);
                    }

                    // Atualizar status (célula 4)
                    let statusHtml = '';
                    if (product.quantity > 10) {
                        statusHtml = '<span class="badge-status status-ok"><i class="fas fa-check me-1"></i>Completo</span>';
                    } else if (product.quantity > 0) {
                        statusHtml = '<span class="badge-status status-low"><i class="fas fa-exclamation-triangle me-1"></i> Repor Agora</span>';
                    } else {
                        statusHtml = '<span class="badge-status status-low"><i class="fas fa-exclamation-circle me-1"></i> Sem Estoque</span>';
                    }
                    cells[4].innerHTML = statusHtml;
                    console.log('Status atualizado');

                    // Atualizar classe da linha
                    row.className = product.quantity == 0 ? 'table-danger' : (product.quantity <= 10 ? 'table-warning' : '');
                    console.log('Classe da linha atualizada');
                }

                // Atualizar atributos data do botão de edição
                const editBtn = row.querySelector('.btn-edit');
                if (editBtn) {
                    editBtn.setAttribute('data-product-name', product.name);
                    editBtn.setAttribute('data-product-category', product.category);
                    editBtn.setAttribute('data-product-price', product.price);
                    editBtn.setAttribute('data-product-quantity', product.quantity);
                    console.log('Atributos data atualizados');
                }

                console.log('Atualização da linha concluída');
            }

            // Função para atualizar contador de produtos
            function updateProductCount() {
                const rows = document.querySelectorAll('tbody tr:not([style*="display: none"])');
                const totalProducts = rows.length;
                const okProducts = Array.from(rows).filter(row => {
                    const quantity = parseInt(row.querySelector('td:nth-child(4)').textContent);
                    return quantity > 10;
                }).length;
                const lowProducts = Array.from(rows).filter(row => {
                    const quantity = parseInt(row.querySelector('td:nth-child(4)').textContent);
                    return quantity > 0 && quantity <= 10;
                }).length;
                const outProducts = Array.from(rows).filter(row => {
                    const quantity = parseInt(row.querySelector('td:nth-child(4)').textContent);
                    return quantity == 0;
                }).length;

                // Atualizar header
                document.querySelector('.card-header h5').textContent = `Produtos Cadastrados (${totalProducts})`;

                // Atualizar badges
                const badges = document.querySelectorAll('.card-header .badge');
                badges[0].textContent = okProducts + ' OK';
                badges[1].textContent = lowProducts + ' Baixo';
                badges[2].textContent = outProducts + ' Esgotado';
            }

            // Função para mostrar alertas
            function showAlert(message, type) {
                const alertDiv = document.createElement('div');
                alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
                alertDiv.setAttribute('role', 'alert');
                alertDiv.innerHTML = `
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;

                // Inserir após o título
                const container = document.querySelector('.container-fluid');
                const firstRow = container.querySelector('.row');
                container.insertBefore(alertDiv, firstRow);

                // Auto-remover após 5 segundos
                setTimeout(() => {
                    if (alertDiv.parentNode) {
                        alertDiv.remove();
                    }
                }, 5000);
            }
        });
    </script>
@endsection
