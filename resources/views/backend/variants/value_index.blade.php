@extends('admin.admin_dashboard')
@section('admin')

<div class="content">

    <!-- Start Content-->
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">

                    <div class="page-title-right">
                        <button type="button"
                                class="btn btn-primary rounded-pill waves-effect"
                                data-bs-toggle="modal"
                                data-bs-target="#valueCreateModal">
                            Add Value
                        </button>
                    </div>

                    <h4 class="page-title">All Values</h4>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">


                        <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>Name</th>
                                    <th>Value</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attributeValues as $key=> $item)
                                <tr>
                                    <td>{{ $key+1 }}</td>
                                    <td>{{ $item->variantAttribute->name }}</td>
                                    <td>{{ $item->value }}</td>
                                    <td>
                                        <a href="#"
                                            class="btn btn-blue rounded-pill waves-effect waves-light">Edit</a>

                                        <a href="#"
                                            class="btn btn-danger rounded-pill waves-effect waves-light"
                                            id="delete">Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div> <!-- end card body-->
                </div> <!-- end card -->
            </div><!-- end col-->
        </div>
        <!-- end row-->
    </div> <!-- container -->

</div> <!-- content -->


<!-- ================= CREATE  MODAL ================= -->
<div class="modal fade" id="valueCreateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('value.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add Value</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">Attribute Name</label>

                    <select name="attribute_id" class="form-control" required>
                        <option value="">-- Select Attribute --</option>
                        @foreach ($variantatAttributes as $attribute)
                            <option value="{{ $attribute->id }}">
                                {{ $attribute->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="modal-body">
                    <label class="form-label">Value Names</label>

                    <div id="value-wrapper">
                        <input type="text" name="value[]" class="form-control mb-2" placeholder="Enter value">
                    </div>

                    <button type="button" class="btn btn-sm btn-primary" onclick="addField()">+ Add More</button>
                </div>

                <script>
                function addField() {
                    let html = `<input type="text" name="value[]" class="form-control mb-2" placeholder="Enter value">`;
                    document.getElementById('value-wrapper').insertAdjacentHTML('beforeend', html);
                }
                </script>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>

            </form>

        </div>
    </div>
</div>



@endsection
