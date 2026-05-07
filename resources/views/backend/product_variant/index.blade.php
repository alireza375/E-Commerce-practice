@extends('admin.admin_dashboard')
@section('admin')

<div class="content">
    <div class="container-fluid">

        {{-- PAGE TITLE --}}
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="page-title">Add Product Variants</h4>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">

                <form method="POST" action="{{ route('product-variants.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row">

                        {{-- PRODUCT NAME --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Product Name">
                        </div>

                        {{-- CATEGORY --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                <option disabled selected>Select Category</option>

                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- UNIT --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Product Unit</label>

                            <select name="unit" class="form-select">
                                <option disabled selected>Select Unit</option>
                                <option value="kg">Kilogram</option>
                                <option value="gm">Gram</option>
                                <option value="pcs">Pieces</option>
                            </select>
                        </div>

                        {{-- PRODUCT TYPE --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Product Type</label>

                            <select name="product_type" id="product_type" class="form-select">
                                <option disabled selected>Select Type</option>
                                <option value="single">Single</option>
                                <option value="variant">Variant</option>
                            </select>
                        </div>

                        {{-- VARIANT SECTION --}}
                        {{-- <div class="card mt-3 d-none" id="variantForm">
                            <div class="card-body">

                                <table class="table table-bordered align-middle">

                                    <thead>
                                        <tr>
                                            <th width="30%">Variant</th>
                                            <th width="60%">Values</th>
                                            <th width="10%">
                                                <button type="button"
                                                    class="btn btn-primary"
                                                    onclick="addRow()">
                                                    +
                                                </button>
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody id="variant-table">

                                        <tr class="variant-row">
                                            <td>
                                                <select
                                                    name="variant_name"
                                                    class="form-select variant-select">

                                                    <option disabled selected>
                                                        Select Variant
                                                    </option>

                                                    @foreach ($product_variants as $variant)
                                                        <option value="{{ $variant->id }}">
                                                            {{ $variant->name }}
                                                        </option>
                                                    @endforeach

                                                </select>
                                            </td>
                                            <td>

                                                <div class="variant-values">

                                                    @foreach ($product_variants as $variant)

                                                        @foreach ($variant->values as $value)

                                                            <div class="d-none align-items-center mb-2 value-item variant-group-{{ $variant->id }}">

                                                                <input
                                                                    type="checkbox"
                                                                    class="form-check-input variant-checkbox me-2"
                                                                    name="value[0][]"
                                                                    value="{{ $value->id }}"
                                                                    data-id="{{ $value->id }}"
                                                                >

                                                                <label class="me-3">
                                                                    {{ $value->value }}
                                                                </label>

                                                                <input
                                                                    type="number"
                                                                    name="stock[0][{{ $value->id }}]"
                                                                    class="form-control d-none stock-input"
                                                                    data-id="{{ $value->id }}"
                                                                    placeholder="Qty"
                                                                    style="width:120px;"
                                                                >

                                                            </div>

                                                        @endforeach

                                                    @endforeach

                                                </div>

                                            </td>

                                            <td>
                                                <button type="button"
                                                    class="btn btn-danger remove-tr">
                                                    X
                                                </button>
                                            </td>

                                        </tr>

                                    </tbody>

                                </table>

                            </div>
                        </div> --}}

                        <div class="card mt-3 d-none" id="variantForm">
    <div class="card-body">

        <table class="table table-bordered align-middle">

            <thead>
                <tr>
                    <th width="30%">Variant</th>
                    <th width="60%">Values</th>
                    <th width="10%">
                        <button type="button" class="btn btn-primary" onclick="addRow()">+</button>
                    </th>
                </tr>
            </thead>

            <tbody id="variant-table">

                <tr class="variant-row">

                    {{-- VARIANT --}}
                    <td>
                        <select class="form-select variant-select">
                            <option disabled selected>Select Variant</option>

                            @foreach ($product_variants as $variant)
                                <option value="{{ $variant->id }}">
                                    {{ $variant->name }}
                                </option>
                            @endforeach
                        </select>
                    </td>

                    {{-- VALUES --}}
                    <td>
                        <div class="variant-values">

                            @foreach ($product_variants as $variant)
                                @foreach ($variant->values as $value)

                                    <div class="d-none align-items-center mb-2 value-item variant-group-{{ $variant->id }}">

                                        {{-- <input type="checkbox"
                                               class="form-check-input variant-checkbox me-2"
                                               value="{{ $value->id }}"> --}}
                                        <input
    type="checkbox"
    class="form-check-input variant-checkbox me-2"
    value="{{ $value->id }}"
>


                                        <label class="me-3">
                                            {{ $value->value }}
                                        </label>

                                        {{-- <input type="number"
                                               class="form-control stock-input d-none"
                                               placeholder="Qty"
                                               style="width:120px;"
                                               name="stock_temp">
                                    </div> --}}
                                    <input
    type="number"
    class="form-control stock-input ms-2"
    placeholder="Qty"
    style="width:120px;"
    disabled
>

                                @endforeach
                            @endforeach

                        </div>
                    </td>

                    {{-- REMOVE --}}
                    <td>
                        <button type="button" class="btn btn-danger remove-tr">X</button>
                    </td>

                </tr>

            </tbody>

        </table>

    </div>
</div>

                        {{-- BUY PRICE --}}
                        <div class="col-md-6 mb-3">
                            <label>Buy Price</label>

                            <input type="number"
                                name="buy_price"
                                class="form-control">
                        </div>

                        {{-- SELL PRICE --}}
                        <div class="col-md-6 mb-3">
                            <label>Sell Price</label>

                            <input type="number"
                                name="sell_price"
                                class="form-control">
                        </div>

                        {{-- STOCK --}}
                        <div class="col-md-6 mb-3" id="stock-field">
                            <label>Stock Quantity</label>

                            <input type="number"
                                name="stock_quantity"
                                id="stock_quantity"
                                class="form-control">
                        </div>

                        {{-- DESCRIPTION --}}
                        <div class="col-md-6 mb-3">
                            <label>Description</label>

                            <textarea name="description"
                                class="form-control"></textarea>
                        </div>

                        {{-- IMAGE --}}
                        <div class="col-md-6 mb-3">
                            <label>Image</label>

                            <input type="file"
                                name="image"
                                class="form-control">
                        </div>

                    </div>

                    <button type="submit"
                        class="btn btn-success mt-3">
                        Save Product
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>

{{-- SCRIPT --}}
<script>

let rowIndex = 0;

/* PRODUCT TYPE TOGGLE */
document.getElementById('product_type').addEventListener('change', function () {

    let variantForm = document.getElementById('variantForm');
    let stockField = document.getElementById('stock-field');
    let stockInput = document.getElementById('stock_quantity');

    if (this.value === 'variant') {

        variantForm.classList.remove('d-none');

        stockField.classList.add('d-none');

        stockInput.disabled = true;

    } else {

        variantForm.classList.add('d-none');

        stockField.classList.remove('d-none');

        stockInput.disabled = false;
    }

});


/* SHOW VALUES BY VARIANT */
document.addEventListener('change', function (e) {

    if (e.target.classList.contains('variant-select')) {

        let variantId = e.target.value;

        let row = e.target.closest('tr');

        // Hide all values
        row.querySelectorAll('.value-item').forEach(item => {

            item.classList.add('d-none');
            item.classList.remove('d-flex');

        });

        // Show selected values
        row.querySelectorAll('.variant-group-' + variantId).forEach(item => {

            item.classList.remove('d-none');
            item.classList.add('d-flex');

        });

    }

});


/* CHECKBOX SHOW STOCK */
document.addEventListener('change', function (e) {

    if (e.target.classList.contains('variant-checkbox')) {

        let id = e.target.dataset.id;

        let row = e.target.closest('tr');

        let input = row.querySelector('.stock-input[data-id="'+id+'"]');

        if (e.target.checked) {

            input.classList.remove('d-none');

        } else {

            input.classList.add('d-none');

            input.value = '';
        }

    }

});


/* REMOVE ROW */
document.addEventListener('click', function (e) {

    if (e.target.closest('.remove-tr')) {

        e.target.closest('tr').remove();

    }

});


/* ADD ROW */
function addRow() {

    rowIndex++;

    let table = document.getElementById('variant-table');

    let firstRow = table.querySelector('.variant-row');

    let clone = firstRow.cloneNode(true);

    /* RESET SELECT */
    clone.querySelector('.variant-select').selectedIndex = 0;

    /* RESET CHECKBOX + INPUT */
    clone.querySelectorAll('input').forEach(input => {

        if (input.type === 'checkbox') {
            input.checked = false;
        }

        if (input.type === 'number') {
            input.value = '';
            input.classList.add('d-none');
        }

    });

    /* HIDE ALL VALUES */
    clone.querySelectorAll('.value-item').forEach(item => {

        item.classList.add('d-none');
        item.classList.remove('d-flex');

    });

    /* FIX NAME INDEX */
    clone.querySelectorAll('input').forEach(input => {

        if (input.name) {

            input.name = input.name.replace(/\[\d+\]/, '[' + rowIndex + ']');

        }

    });

    table.appendChild(clone);
}

</script>

<script>
document.querySelector("form").addEventListener("submit", function () {

    let variantData = [];

    document.querySelectorAll(".variant-row").forEach((row) => {

        let variantSelect = row.querySelector(".variant-select");
        if (!variantSelect || !variantSelect.value) return;

        let variantId = variantSelect.value;
        let variantName = variantSelect.selectedOptions[0].innerText;

        let values = [];

        row.querySelectorAll(".variant-checkbox:checked").forEach((checkbox) => {

            let valueId = checkbox.value;

            let stockInput = checkbox.closest(".align-items-center")
                .querySelector(".stock-input");

            values.push({
                value_id: valueId,
                stock: stockInput ? stockInput.value : 0
            });
        });

        variantData.push({
            variant_id: variantId,
            variant: variantName,
            values: values
        });
    });

    document.getElementById("variant_data").value = JSON.stringify(variantData);
});
</script>

@endsection