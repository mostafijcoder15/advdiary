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
    @if((Auth::user()->user_type ==2 && admin_has_permission('FAQ & Support')) || Auth::user()->user_type ==1)
        <li class="custom-tab-item me-2 mb-2" role="presentation">
            <a class="custom-tab-link {{ active(url('dashboard/faq-support')) }}" href="{{ url('dashboard/faq-support') }}">
                FAQ & Support
            </a>
        </li>
    @endif
    @if((Auth::user()->user_type ==2 && admin_has_permission('Terms & Condition')) || Auth::user()->user_type ==1)
        <li class="custom-tab-item me-2 mb-2" role="presentation">
            <a class="custom-tab-link {{ active(url('dashboard/terms-and-condition')) }}" href="{{ url('dashboard/terms-and-condition') }}">
                Terms & Condition
            </a>
        </li>
    @endif
    @if((Auth::user()->user_type ==2 && admin_has_permission('Refund and Return Policy')) || Auth::user()->user_type ==1)
        <li class="custom-tab-item me-2 mb-2" role="presentation">
            <a class="custom-tab-link {{ active(url('dashboard/return-policy')) }}" href="{{ url('dashboard/return-policy') }}">
                Refund and Return Policy
            </a>
        </li>
    @endif
    @if(Auth::user()->user_type ==2 && admin_has_permission('User Guide'))
        <li class="custom-tab-item me-2 mb-2" role="presentation">
            <a class="custom-tab-link {{ active(url('dashboard/features')) }}" href="{{ url('dashboard/features') }}">
                User Guide
            </a>
        </li>
    @endif
</ul>



