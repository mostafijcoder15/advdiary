<style>
.custom-tab-nav {
    list-style: none;
    margin: 0;
    padding: 0;
}

.custom-tab-link {
    display: inline-block;
    padding: 8px 15px;
    border-radius: 50px;
    background-color: #e9ecef;
    color: #333;
    text-decoration: none;
    border: 1px solid #dee2e6;
    transition: all 0.3s ease;
    font-weight: 500;
}

.custom-tab-link:hover {
    background-color: #141639c4;
    color: #fff;
    border-color: #141639c4;
}

.custom-tab-link.active {
    background-color: #141639c4;
    color: #fff;
    border-color: #141639c4;
}



</style>


<ul class="custom-tab-nav d-flex flex-wrap p-3 bg-white border rounded shadow-sm mb-3 list-unstyled" id="custom-tab" role="tablist">
    @if(admin_has_permission('Permission Settings'))
        <li class="custom-tab-item me-2 mb-2" role="presentation">
            <a class="custom-tab-link {{ active(url('dashboard/permissions')) }}" href="{{ url('dashboard/permissions') }}">
                Permission Settings
            </a>
        </li>
    @endif
    @if(admin_has_permission('Role Wise Permission'))
        <li class="custom-tab-item me-2 mb-2" role="presentation">
            <a class="custom-tab-link {{ request()->routeIs('role.roles','role.create','role.edit') ? 'active' : ''}}" href="{{ url('dashboard/roles') }}">
                Role wise permission
            </a>
        </li>
    @endif
    @if(admin_has_permission('User Management'))
        <li class="custom-tab-item me-2 mb-2" role="presentation">
            <a class="custom-tab-link {{ active(url('dashboard/admin-user')) }}" href="{{ url('dashboard/admin-user') }}">
                User Management
            </a>
        </li>
    @endif


</ul>



