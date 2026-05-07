@extends('admin.admin_dashboard')

@section('admin')

<div class="content">
    <div class="container-fluid">

        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">Add Variants</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Add Variants</h4>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <h4 class="header-title">
                            Product Variants Attribute List
                        </h4>

                        <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>Attribute Name</th>
                                    <th>Attribute Value</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            {{-- <tbody>
                                @forelse($attributes as $key => $attribute)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>{{ $attribute->name }}</td>

                                        <td>
                                            N/A
                                        </td>

                                        <td>
                                            <a href="#" class="btn btn-sm btn-info">Edit</a>
                                            <a href="#" class="btn btn-sm btn-danger">Delete</a>
                                        </td>
                                    </tr>
                                @endforeach  
                            </tbody> --}}

                        </table>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ================= MODAL ================= -->
{{-- <div class="modal fade" id="valueModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('value.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add Value</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">Attribute Name</label>
                    <section class="form-group">
                        <select name="attribute_id" class="form-select" required>
                            <option value="" disabled selected>Select Attribute</option>
                            @foreach($attributes as $attribute)
                                <option value="{{ $attribute->id }}">{{ $attribute->name }}</option>
                            @endforeach
                        </select>
                    </section>
                </div>

                <div class="modal-body">
                    <label class="form-label">Value Name</label>
                    <input type="text" name="value" class="form-control"
                           placeholder="e.g. Color, Size" required>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        Save
                    </button>
                </div>

            </form>

        </div>
    </div>
</div> --}}

<!-- ================= MODAL ================= -->
{{-- <div class="modal fade" id="attributeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('attribute.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add Attribute</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">Attribute Name</label>
                    <input type="text" name="name" class="form-control"
                           placeholder="e.g. Color, Size" required>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        Save
                    </button>
                </div>

            </form>

        </div>
    </div>
</div> --}}

@endsection