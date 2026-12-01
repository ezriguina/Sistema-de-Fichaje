{{--
    Filtro de busqueda en cliente para tablas.
    Uso: <input data-table-filter="#idTabla"> + @include('admin._table_filter')
    (Cuando tengas backend puedes sustituirlo por busqueda en servidor.)
--}}
@push('scripts')
    <script>
        document.querySelectorAll('[data-table-filter]').forEach(function (input) {
            const filas = document.querySelectorAll(input.dataset.tableFilter + ' tbody tr');
            input.addEventListener('input', function () {
                const texto = input.value.trim().toLowerCase();
                filas.forEach(function (fila) {
                    fila.style.display = fila.textContent.toLowerCase().includes(texto) ? '' : 'none';
                });
            });
        });
    </script>
@endpush
