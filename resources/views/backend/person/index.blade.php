@extends('admin.admin_dashboard')
@section('admin')

<div class="content">
    <div class="container-fluid">
        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="page-title">Add Educational Qualification</h4>
                </div>
            </div>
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

        <!-- Hidden Form -->
        <div class="card d-none" id="variantForm">
            <div class="card-body">
                <form method="post" action="{{ route('store.education') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label>Product Type</label>
                            <table class="table table-bordered" id="dynamicAddRemove">
                                <tr>
                                    <th>Title</th>
                                    <th>Institution</th>
                                    <th>Board</th>
                                    <th>Result</th>
                                    <th>Year</th>
                                    <th>
                                        <button type="button" class="btn btn-primary" onclick="addRow()">
                                            <i class="fas fa-plus-circle"></i>
                                        </button>
                                    </th>
                                </tr>

                                <tbody id="education-table">
                                    <tr>
                                        <td>
                                            <input type="text" name="title[]" class="form-control" placeholder="Title">
                                        </td>

                                        <td>
                                            <input type="text" name="institution[]" class="form-control" placeholder="Institution">
                                        </td>

                                        <td>
                                            <input type="text" name="board[]" class="form-control" placeholder="Board">
                                        </td>

                                        <td>
                                            <input type="text" name="result[]" class="form-control" placeholder="Result">
                                        </td>

                                        <td>
                                            <input type="number" name="year[]" class="form-control" placeholder="Year">
                                        </td>

                                        <td>
                                            <i class="fas fa-trash btn btn-danger remove-tr"></i>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success mt-3">
                        Save
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>

<script>

    // Show Hide Variant Form
    document.getElementById('product_type').addEventListener('change', function () {
        
        let variantForm = document.getElementById('variantForm');
        if (this.value === 'variant') {
            variantForm.classList.remove('d-none');
        } else {
            variantForm.classList.add('d-none');
        }
    });


    // Add Row
    function addRow() {

        let html = `
        <tr>
            <td><input type="text" name="title[]" class="form-control" placeholder="Title"></td>
            <td><input type="text" name="institution[]" class="form-control" placeholder="Institution"></td>
            <td><input type="text" name="board[]" class="form-control" placeholder="Board"></td>
            <td><input type="text" name="result[]" class="form-control" placeholder="Result"></td>
            <td><input type="text" name="year[]" class="form-control" placeholder="Year"></td>

            <td>
                <i class="fas fa-trash btn btn-danger remove-tr"></i>
            </td>
        </tr>
        `;

        document.getElementById('education-table')
            .insertAdjacentHTML('beforeend', html);
    }


    // Remove Row
    document.addEventListener('click', function (e) {

        if (e.target.classList.contains('remove-tr')) {
            e.target.closest('tr').remove();
        }

    });

</script>

@endsection