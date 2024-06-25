@extends('layout.vendor')
@section('section')
    <x-bread stitle="Roles" route="admin.business.all" title="Edit Report Scheduling" />

    <form action="{{ route('report.preferences.save') }}" method="post" class="row" id="preferencesForm">
        @csrf
        <input type="hidden" name="frequency" id="selectedFrequency" value="{{ $frequencies->report_intervals }}">
        <div class="col-lg-8">
            <div class="card-box">
                <h4 class="header-title mb-3">Select Interval</h4>
                <div class="row">
                    @foreach (config('constants.FREQUENCY') as $preference)
                        <div class="custom-control custom-checkbox col-sm-2 col-md-3">
                            <input type="checkbox" class="custom-control-input toggle" value="{{ $preference }}"
                                name="settings[]" id="{{ $preference }}"
                                {{ $frequencies->report_intervals === $preference ? 'checked' : '' }}>
                            <label class="custom-control-label font-weight-normal"
                                for="{{ $preference }}">{{ ucfirst($preference) }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-box">
                <h4 class="header-title mb-3">Report Preferences</h4>
                <div class="form-group">
                    <label for="valuation">Valuation</label>
                    <select name="valuation" id="valuation" class="form-control">
                        <option value="YES" {{ $frequencies->valuation === 'YES' ? 'selected' : '' }}>YES</option>
                        <option value="NO" {{ $frequencies->valuation === 'NO' ? 'selected' : '' }}>NO</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="income">Income</label>
                    <select name="income" id="income" class="form-control">
                        <option value="YES" {{ $frequencies->income === 'YES' ? 'selected' : '' }}>YES</option>
                        <option value="NO" {{ $frequencies->income === 'NO' ? 'selected' : '' }}>NO</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="expense">Expense</label>
                    <select name="expense" id="expense" class="form-control">
                        <option value="YES" {{ $frequencies->expense === 'YES' ? 'selected' : '' }}>YES</option>
                        <option value="NO" {{ $frequencies->expense === 'NO' ? 'selected' : '' }}>NO</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="sales">Sales</label>
                    <select name="sales" id="sales" class="form-control">
                        <option value="YES" {{ $frequencies->sales === 'YES' ? 'selected' : '' }}>YES</option>
                        <option value="NO" {{ $frequencies->sales === 'NO' ? 'selected' : '' }}>NO</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="transfers">Transfers</label>
                    <select name="transfers" id="transfers" class="form-control">
                        <option value="YES" {{ $frequencies->transfers === 'YES' ? 'selected' : '' }}>YES</option>
                        <option value="NO" {{ $frequencies->transfers === 'NO' ? 'selected' : '' }}>NO</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="purchases">Purchases</label>
                    <select name="purchases" id="purchases" class="form-control">
                        <option value="YES" {{ $frequencies->purchases === 'YES' ? 'selected' : '' }}>YES</option>
                        <option value="NO" {{ $frequencies->purchases === 'NO' ? 'selected' : '' }}>NO</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="general">General</label>
                    <select name="general" id="general" class="form-control">
                        <option value="YES" {{ $frequencies->general === 'YES' ? 'selected' : '' }}>YES</option>
                        <option value="NO" {{ $frequencies->general === 'NO' ? 'selected' : '' }}>NO</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card-box mb-2">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="phone-number-1" class="col-form-label">@lang('general.Choose How To Receive Reports')</label>
                                <br>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12 col-md-12 text-center">
                        <button type="submit" class="btn btn-primary waves-effect waves-light">Save Schedule</button>
                    </div>
                </div>
            </div>
        </div>
    </form> <!-- end col -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        $(document).ready(function() {
            // Check/Uncheck all checkboxes
            $("#select-all").change(function() {
                $(".toggle").prop('checked', $(this).prop("checked"));
                updateHiddenInput();
            });

            // Allow only one checkbox to be checked at a time
            $(".toggle").change(function() {
                if ($(this).prop("checked")) {
                    $(".toggle").not(this).prop('checked', false);
                    $("#select-all").prop('checked', false);
                }
                updateHiddenInput();
            });

            function updateHiddenInput() {
                var selectedFrequency = $(".toggle:checked").val();
                $("#selectedFrequency").val(selectedFrequency);
            }
        });
    </script>
@endsection
