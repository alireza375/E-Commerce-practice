<div class="left-side-menu">

    <div class="h-100" data-simplebar>

        <!-- User box -->


        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <ul id="side-menu">

                <li class="menu-title">Navigation</li>

                <li>
                    <a href="{{ route('admin.admin_dashboard') }}">
                        <i class="mdi mdi-view-dashboard-outline"></i>
                        <span> Dashboards </span>
                    </a>
                </li>

                <li class="mt-2 menu-title">Menu</li>

                <li>
                    <a href="#category" data-bs-toggle="collapse">
                        <i class="fa-sharp fa-solid fa-person-chalkboard"></i>
                        <span> Category Manage </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="category">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('all.category') }}">All Category</a>
                            </li>

                        </ul>
                    </div>
                </li>

                <li>
                    <a href="#variant" data-bs-toggle="collapse">
                        <i class="fa-sharp fa-solid fa-person-chalkboard"></i>
                        <span> Variant Manage </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="variant">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('variant.index') }}">Product Variants</a>
                            </li>
                            <li>
                                <a href="{{ route('attribute.index') }}">Variant Attributes</a>
                            </li>
                             <li>
                                <a href="{{ route('attribute-value.index') }}">Variant Values</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li>
                    <a href="#addrow" data-bs-toggle="collapse">
                        <i class="fa-sharp fa-solid fa-person-chalkboard"></i>
                        <span> Test Add Row </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="addrow">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('person.index') }}">Education Add Row</a>
                            </li>
                            {{-- <li>
                                <a href="{{ route('product.variant.index') }}">Product Variants</a>
                            </li> --}}
                        </ul>
                    </div>

                </li>

                <li>
                    <a href="#product" data-bs-toggle="collapse">
                        <i class="fa-sharp fa-solid fa-person-chalkboard"></i>
                        <span> Product Manage </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="product">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('all.product') }}">All Product</a>
                            </li>
                            <li>
                                {{-- {{ route('add.product') }}  --}}
                                <a href="{{ route('product.variant.index') }}">Add Product</a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
        </li>
        </ul>

    </div>
    <!-- End Sidebar -->

    <div class="clearfix"></div>

</div>
<!-- Sidebar -left -->

</div>
