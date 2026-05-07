<div class="content">
    <div class="container-fluid">

        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="page-title">Add Product</h4>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="card">
            <div class="card-body">

                <form method="post" action="#" enctype="multipart/form-data">
                    @csrf

                    <div class="row">

                        {{-- Product Name --}}
                        <div class="col-md-6 mb-3">
                            <label>Product Name</label>
                            <input type="text" name="name" class="form-control">
                        </div>

                        {{-- Category --}}
                        <div class="col-md-6 mb-3">
                            <label>Category</label>
                            <select name="category_id" class="form-select">
                                <option disabled selected>Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Unit --}}
                        <div class="col-md-6 mb-3">
                            <label>Product Unit</label>
                            <select name="unit" class="form-select">
                                <option disabled selected>Select Unit</option>
                                <option value="kg">Kilogram</option>
                                <option value="gm">Gram</option>
                                <option value="pcs">Pieces</option>
                            </select>
                        </div>

                        {{-- Product Type --}}
                        <div class="col-md-6 mb-3">
                            <label>Product Type</label>
                            <select name="product_type" id="product_type" class="form-select">
                                <option disabled selected>Select Type</option>
                                <option value="single">Single</option>
                                <option value="variant">Variant</option>
                            </select>
                        </div>

                        {{-- VARIANT SECTION --}}
                        <div class="col-md-12" id="variant-section" style="display:none;">
                            <div class="card p-3">
                                <h5>Product Variants</h5>

                                <button type="button" id="addVariantBtn" class="btn btn-primary mb-3">
                                    <i class="fa-solid fa-plus"></i> Add Variant
                                </button>
                                <div id="variant-wrapper"></div>
                            </div>
                        </div>

                        {{-- Stock --}}
                        <div class="col-md-6 mb-3">
                            <label>Quantity</label>
                            <input type="number" name="stock" class="form-control">
                        </div>

                        {{-- Buying Price --}}
                        <div class="col-md-6 mb-3">
                            <label>Buying Price</label>
                            <input type="number" step="0.01" name="buying_price" class="form-control">
                        </div>

                        {{-- Selling Price --}}
                        <div class="col-md-6 mb-3">
                            <label>Selling Price</label>
                            <input type="number" step="0.01" name="selling_price" class="form-control">
                        </div>

                        {{-- Description --}}
                        <div class="col-md-6 mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>

                        {{-- Image --}}
                        <div class="col-md-6 mb-3">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" class="form-select">
                                <option disabled selected>Select Status</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                    </div>

                    <button type="submit" class="btn btn-success mt-3">
                        Save Product
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>

{{-- JS --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const productType = document.getElementById('product_type');
    const variantSection = document.getElementById('variant-section');

    function toggleVariant() {
        variantSection.style.display = (productType.value === 'variant') ? 'block' : 'none';
    }

    productType.addEventListener('change', toggleVariant);
    toggleVariant();

});
</script>
