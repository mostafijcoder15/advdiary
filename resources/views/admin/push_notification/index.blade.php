@extends('admin.master')

@section('admin')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Push Notification</h1>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-10">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Send notification to mobile app users</h3>
                    </div>

                    <form action="{{ route('admin.push-notification.send') }}" method="POST">
                        @csrf

                        <div class="card-body">
                            <div class="form-group">
                                <label>Target</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="target_type" id="target_all" value="all_users" {{ old('target_type', 'all_users') == 'all_users' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="target_all">All Users</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="target_type" id="target_users" value="selected_users" {{ old('target_type') == 'selected_users' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="target_users">Selected Users</label>
                                    </div>
                                </div>
                                @error('target_type') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group" id="users_field" style="{{ old('target_type') == 'selected_users' ? '' : 'display:none;' }}">
                                <label>Select Users</label>

                                <div class="mb-2">
                                    <input type="text" class="form-control form-control-sm" id="user_search" placeholder="Search by name / email / id">
                                </div>
                                <div class="mb-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="select_all_users">Select all</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="clear_users">Clear</button>
                                    <span class="text-muted ml-2" id="selected_count"></span>
                                </div>

                                <div id="users_list" style="max-height:260px; overflow-y:auto; border:1px solid #ced4da; border-radius:4px; padding:8px;">
                                    @forelse($clients as $client)
                                        <div class="form-check user-row" data-search="{{ strtolower($client->name . ' ' . $client->email . ' ' . $client->id) }}">
                                            <input class="form-check-input user-checkbox" type="checkbox" name="user_ids[]" value="{{ $client->id }}" id="user_{{ $client->id }}" {{ in_array($client->id, old('user_ids', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="user_{{ $client->id }}">
                                                {{ $client->name }} ({{ $client->email }}) #{{ $client->id }}
                                            </label>
                                        </div>
                                    @empty
                                        <p class="text-muted mb-0">No active client users found.</p>
                                    @endforelse
                                </div>
                                @error('user_ids') <span class="text-danger">{{ $message }}</span> @enderror
                                @error('user_ids.*') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="title">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title" maxlength="255" value="{{ old('title') }}" placeholder="Notification title">
                                @error('title') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="body">Body <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="body" name="body" rows="3" placeholder="Notification message">{{ old('body') }}</textarea>
                                @error('body') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="route">Deep-link Route</label>
                                <select class="form-control" id="route" name="route">
                                    @foreach($routes as $key => $label)
                                        <option value="{{ $key }}" {{ old('route', 'HOME') == $key ? 'selected' : '' }}>{{ $key }} — {{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('route') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="id">ID <small class="text-muted">(case id / support token id)</small></label>
                                        <input type="text" class="form-control" id="id" name="id" value="{{ old('id') }}" placeholder="Required for CASE_DETAILS / COMMENTS">
                                        @error('id') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="url">URL <small class="text-muted">(required for WEB_URL)</small></label>
                                        <input type="text" class="form-control" id="url" name="url" value="{{ old('url') }}" placeholder="https://...">
                                        @error('url') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="image_url">Image URL <small class="text-muted">(optional)</small></label>
                                <input type="text" class="form-control" id="image_url" name="image_url" value="{{ old('image_url') }}" placeholder="https://.../banner.jpg">
                                @error('image_url') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Send Notification</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    $(function () {
        function updateCount() {
            $('#selected_count').text($('.user-checkbox:checked').length + ' selected');
        }

        function toggleUsersField() {
            if ($('#target_users').is(':checked')) {
                $('#users_field').show();
            } else {
                $('#users_field').hide();
            }
            updateCount();
        }

        $('input[name="target_type"]').on('change', toggleUsersField);
        $('.user-checkbox').on('change', updateCount);

        $('#user_search').on('input', function () {
            var q = $(this).val().toLowerCase();
            $('.user-row').each(function () {
                $(this).toggle($(this).data('search').indexOf(q) !== -1);
            });
        });

        $('#select_all_users').on('click', function () {
            $('.user-row:visible .user-checkbox').prop('checked', true);
            updateCount();
        });

        $('#clear_users').on('click', function () {
            $('.user-checkbox').prop('checked', false);
            updateCount();
        });

        toggleUsersField();
    });
</script>
@endpush
