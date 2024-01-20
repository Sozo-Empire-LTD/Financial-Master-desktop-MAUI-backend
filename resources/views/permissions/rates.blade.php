@extends('layout.vendor')
@section('section')
    <div class="row">
        <!-- Display current rates here -->
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Current Rates</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card-box">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <tbody>
                        <tr>
                            <td>XAF Rate: {{ $existingRates ? $xafRate : '' }}</td>
                            <td>NGN Rate: {{ $existingRates ? $ngnRate : '' }}</td>
                            <td>USD Rate: {{ $existingRates ? $usdRate : '' }}</td>
                            <td>EUR Rate: {{ $existingRates ? $eurRate : '' }}</td>
                            <td><button class="btn btn-primary" data-toggle="modal" data-target="#editRatesModal">Edit Rates</button></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Rates Modal -->
    <div class="modal fade" id="editRatesModal" tabindex="-1" role="dialog" aria-labelledby="editRatesModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editRatesModalLabel">Edit Rates</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Edit Rates Form -->
                    <form method="POST" action="{{ route('user.update.rates') }}">
                        @csrf

                        <div class="form-group">
                            <label for="xaf">XAF Rate:</label>
                            <input type="number" name="xaf" step="0.0001" min="0" value="{{ App\Currency::where('name', 'XAF')->value('rate') }}">
                        </div>

                        <div class="form-group">
                            <label for="ngn">NGN Rate:</label>
                            <input type="number" name="ngn" step="0.0001" min="0" value="{{ App\Currency::where('name', 'NGN')->value('rate') }}">
                        </div>

                        <div class="form-group">
                            <label for="usd">USD Rate:</label>
                            <input type="number" name="usd" step="0.0001" min="0" value="{{ App\Currency::where('name', 'USD')->value('rate') }}">
                        </div>

                        <div class="form-group">
                            <label for="eur">EUR Rate:</label>
                            <input type="number" name="eur" step="0.0001" min="0" value="{{ App\Currency::where('name', 'EUR')->value('rate') }}">
                        </div>

                        <button type="submit" class="btn btn-primary">Update Rates</button>
                    </form>

                </div>

            </div>
        </div>
    </div>
@endsection