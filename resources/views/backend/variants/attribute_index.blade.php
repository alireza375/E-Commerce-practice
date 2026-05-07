@extends('admin.admin_dashboard')

@section('admin')

<div class="content">

    <div class="container-fluid">

        <!-- PAGE TITLE -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">

                    <div class="page-title-right">
                        <button type="button"
                                class="btn btn-primary rounded-pill waves-effect"
                                data-bs-toggle="modal"
                                data-bs-target="#attributeCreateModal">
                            Add Attribute
                        </button>
                    </div>

                    <h4 class="page-title">All Attributes</h4>

                </div>
            </div>
        </div>

        <!-- TABLE -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($attributes as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->name }}</td>

                                    <td>

                                        <!-- EDIT BUTTON -->
                                        <button type="button"
                                                class="btn btn-info btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#attributeEditModal"
                                                data-id="{{ $item->id }}"
                                                data-name="{{ $item->name }}">
                                            Edit
                                        </button>

                                        <!-- DELETE -->
                                        <a href="{{ route('attribute.delete', $item->id) }}"
                                           class="btn btn-danger btn-sm rounded-pill"
                                           id="delete">
                                            Delete
                                        </a>

                                    </td>
                                </tr>
                                @endforeach
                            </tbody>

                        </table>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>


<!-- ================= CREATE ATTRIBUTE MODAL ================= -->
<div class="modal fade" id="attributeCreateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('attribute.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add Attribute</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">Attribute Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- ================= EDIT ATTRIBUTE MODAL ================= -->
<div class="modal fade" id="attributeEditModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="editForm" action="" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Edit Attribute</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">Attribute Name</label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- ================= SCRIPT ================= -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    var editModal = document.getElementById('attributeEditModal');

    editModal.addEventListener('show.bs.modal', function (event) {

        var button = event.relatedTarget;

        var id = button.getAttribute('data-id');
        var name = button.getAttribute('data-name');

        document.getElementById('editName').value = name;

        // set dynamic action
        document.getElementById('editForm').action = "/update/attribute/" + id;
    });

});
</script>

@endsection