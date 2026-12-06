(function () {
    function maskCpf(value) {
        const digits = value.replace(/\D/g, '').slice(0, 11);
        return digits
            .replace(/(\d{3})(\d)/, '$1.$2')
            .replace(/(\d{3})(\d)/, '$1.$2')
            .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    }

    function maskCep(value) {
        const digits = value.replace(/\D/g, '').slice(0, 8);
        return digits.replace(/(\d{5})(\d)/, '$1-$2');
    }

    function maskTelefone(value) {
        const digits = value.replace(/\D/g, '').slice(0, 11);
        if (digits.length <= 10) {
            return digits
                .replace(/(\d{2})(\d)/, '($1) $2')
                .replace(/(\d{4})(\d)/, '$1-$2');
        }
        return digits
            .replace(/(\d{2})(\d)/, '($1) $2')
            .replace(/(\d{5})(\d)/, '$1-$2');
    }

    const formatters = {
        cpf: maskCpf,
        cep: maskCep,
        telefone: maskTelefone
    };

    document.querySelectorAll('input[data-mask]').forEach(function (input) {
        const formatter = formatters[input.dataset.mask];
        if (!formatter) {
            return;
        }
        if (input.value) {
            input.value = formatter(input.value);
        }
        input.addEventListener('input', function () {
            input.value = formatter(input.value);
        });
    });

    document.querySelectorAll('[data-combo]').forEach(function (combo) {
        const hidden = combo.querySelector('input[type="hidden"]');
        const input = combo.querySelector('.combo-input');
        const list = combo.querySelector('.combo-list');
        const items = Array.from(combo.querySelectorAll('.combo-item'));
        const isRequired = input.hasAttribute('required');
        let selectedLabel = input.value;

        function normalizeText(str) {
            return str
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toLowerCase();
        }

        function filterItems(query) {
            const rawQuery = normalizeText(query.trim());
            const digitQuery = rawQuery.replace(/\D/g, '');

            items.forEach(function (item) {
                if (item.dataset.value === '') {
                    item.hidden = false;
                    return;
                }
                const text = normalizeText(item.textContent);
                const valueDigits = item.dataset.value.replace(/\D/g, '');
                const matchesText = rawQuery === '' || text.includes(rawQuery);
                const matchesDigits = digitQuery !== '' && valueDigits.includes(digitQuery);
                item.hidden = !(matchesText || matchesDigits);
            });
        }

        function openList() {
            list.hidden = false;
        }

        function closeList() {
            list.hidden = true;
        }

        input.addEventListener('focus', function () {
            filterItems(input.value === selectedLabel ? '' : input.value);
            openList();
        });

        input.addEventListener('click', function () {
            filterItems(input.value === selectedLabel ? '' : input.value);
            openList();
        });

        input.addEventListener('input', function () {
            if (input.value !== selectedLabel) {
                hidden.value = '';
                selectedLabel = '';
            }
            if (isRequired && !hidden.value) {
                input.setCustomValidity('Selecione uma opção da lista.');
            } else {
                input.setCustomValidity('');
            }
            filterItems(input.value);
            openList();
        });

        items.forEach(function (item) {
            item.addEventListener('mousedown', function (event) {
                event.preventDefault();
                const val = item.dataset.value;
                hidden.value = val;
                selectedLabel = val ? item.textContent : '';
                input.value = selectedLabel;
                input.setCustomValidity('');
                items.forEach(function (other) {
                    other.classList.toggle('is-selected', other === item && val !== '');
                });
                closeList();
            });
        });

        document.addEventListener('click', function (event) {
            if (!combo.contains(event.target)) {
                closeList();
            }
        });
    });
})();
