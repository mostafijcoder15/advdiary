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
    @if(admin_has_permission('Client Category'))
    <li class="custom-tab-item me-2 mb-2" role="presentation">
        <a class="custom-tab-link {{ active(url('dashboard/client-category')) }}" href="{{ url('dashboard/client-category') }}">
            Client Category
        </a>
    </li>
    @endif
    @if(admin_has_permission('Case-Category'))
    <li class="custom-tab-item me-2 mb-2" role="presentation">
        <a class="custom-tab-link {{ active(url('dashboard/case-category')) }}" href="{{ url('dashboard/case-category') }}">
            Case Category
        </a>
    </li>
    @endif
    @if(admin_has_permission('Status Setting'))
    <li class="custom-tab-item me-2 mb-2" role="presentation">
        <a class="custom-tab-link {{ active(url('dashboard/status-setting')) }}" href="{{ url('dashboard/status-setting') }}">
            Status Setting
        </a>
    </li>
    @endif
    @if(admin_has_permission('Fixed For/Step'))
    <li class="custom-tab-item me-2 mb-2" role="presentation">
        <a class="custom-tab-link {{ active(url('dashboard/fixed-for-step')) }}" href="{{ url('dashboard/fixed-for-step') }}">
            Fixed For/Step
        </a>
    </li>
    @endif

</ul>



