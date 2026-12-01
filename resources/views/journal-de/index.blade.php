@extends('layouts.admin')
@section('content')
    <style>
        .journal-filter .filter-label {
            display: block;
            margin-bottom: .25rem;
            font-size: .75rem;
            font-weight: 500;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: .03em;
        }

        .journal-filter .form-control,
        .journal-filter .input-group-text,
        .journal-filter .btn {
            height: calc(2.25rem + 2px);
        }

        .journal-filter .input-group-text {
            background: #fff;
            color: #8a94a6;
        }

        .journal-filter .input-group .form-control {
            border-left: 0;
        }

        .journal-filter .filter-actions {
            display: flex;
            gap: .5rem;
            white-space: nowrap;
        }

        .journal-filter .filter-actions .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 !important;
        }

        /* select2 ឱ្យកម្ពស់ស្មើ input */
        .journal-filter .select2-container .select2-selection--single {
            height: calc(2.25rem + 2px);
            display: flex;
            align-items: center;
        }
        .journal-filter .select2-container { 
            width: 100% !important; 
        }
    </style>
    <div class="row mb-2">
        <div class="col-md-6">
            <h3 class="">Journal DE Report</h3>
        </div>
    </div>
    <div class="card mb-2 journal-filter">
        <div class="card-body py-3">
            <div class="form-row align-items-end">

                {{-- From Date --}}
                <div class="col-12 col-sm-6 col-md-4 col-xl mb-2 mb-xl-0">
                    <label class="filter-label" for="from_date">From Date</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fal fa-calendar-alt"></i></span>
                        </div>
                        <input type="text" class="form-control btn-filter JournalDatepicker" name="from_date" id="from_date" value="{{ \Carbon\Carbon::now()->startOfMonth()->format('d-m-Y') }}" placeholder="From Date" autocomplete="off">
                    </div>
                </div>

                {{-- To Date --}}
                <div class="col-12 col-sm-6 col-md-4 col-xl mb-2 mb-xl-0">
                    <label class="filter-label" for="to_date">To Date</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fal fa-calendar-alt"></i></span>
                        </div>
                        <input type="text" class="form-control btn-filter JournalDatepicker" name="to_date" id="to_date" value="{{ \Carbon\Carbon::now()->endOfMonth()->format('d-m-Y') }}" placeholder="To Date" autocomplete="off">
                    </div>
                </div>

                {{-- Branch --}}
                <div class="col-12 col-sm-6 col-md-4 col-xl mb-2 mb-xl-0">
                    <label class="filter-label" for="branch_id">Branch</label>
                    <select class="select2 form-control btn-filter" id="branch_id" name="branch_id">
                        <option value="">All Branch</option>
                        @foreach ($branch as $item)
                            <option value="{{ $item->ID }}">
                                {{ app()->getLocale() == 'en' ? $item->Description : $item->LocalDescription }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Category --}}
                <div class="col-12 col-sm-6 col-md-4 col-xl mb-2 mb-xl-0">
                    <label class="filter-label" for="category">CategoryID</label>
                    <input type="text" class="form-control" name="category" id="category" placeholder="CategoryID" autocomplete="off">
                </div>

                {{-- Module --}}
                <div class="col-12 col-sm-6 col-md-4 col-xl mb-2 mb-xl-0">
                    <label class="filter-label" for="module">Module</label>
                    <select class="select2 form-control btn-filter" id="module" name="module">
                        <option value="">All Module</option>
                        @foreach (['FT','BC','SO','LC','PD','TO','DP','BF','WD','MJII','SF','TC','AC','LR','FAM'] as $m)
                            <option value="{{ $m }}">{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Buttons --}}
                <div class="col-12 col-md-auto mt-2 mt-xl-0 filter-actions">
                    <button type="button" class="btn btn-outline-secondary btn-search mr-1" id="btn-search">
                        <span class="btn-txt"><i class="fal fa-search mr-1"></i>Search</span>
                        <span class="loading-icon" style="display:none"><i class="fa fa-spinner fa-spin"></i></span>
                    </button>

                    @if(Auth::user()->can('Journal Detail Export'))
                        <button type="button" class="btn btn-info waves-effect waves-themed btn_excel" id="btn-download">
                            <span class="btn-text-excel"><i class="fal fa-arrow-circle-down mr-1"></i>Download</span>
                            <span id="btn-text-loading-excel" style="display:none"><i class="fa fa-spinner fa-spin"></i></span>
                        </button>
                    @endif
                </div>

            </div>
        </div>
    </div>
    {!! app('toastr')->message() !!}
    <div id="panel-1" class="panel">
        <div class="panel-hdr">
            <h2>
                Journal DE Report
            </h2>
        </div>
        <div class="panel-container show">
            <div class="panel-content">
                <div class="table-responsive">
                    <table id="tbl_journal_de" class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>Branch</th>
                                <th>TransactionDate</th>
                                <th>ID</th>
                                <th>Description</th>
                                <th>CategoryID</th>
                                <th>GL_KEYS</th>
                                <th>Currency</th>
                                <th>DebitCredit</th>
                                <th>Amount</th>
                                <th>PrevBalance</th>
                                <th>Module</th>
                                <th>Transaction</th>
                                <th>Reference</th>
                                <th>LCYAmount</th>
                                <th>LCYPrevBalance</th>
                                <th>UserReference</th>
                                <th>Account</th>
                                <th>CustomerID</th>
                                <th>Status</th>
                                <th>Inputter</th>
                                <th>Createdon</th>
                                <th>Authorizer</th>
                                <th>Authorizeon</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        const toIso = s => s ? s.split('-').reverse().join('-') : '';   // 01-10-2026 -> 2026-10-01
        let from_date = toIso($('#from_date').val());
        let to_date   = toIso($('#to_date').val());
        let branch_id = $('#branch_id').val();
        let module = $('#module').val();
        let category = $('#category').val();
        $(function(){
            $('.btn-search').on('click', function () {
                $('#loading-overlay').hide();
                branch_id = $('#branch_id').val();
                module = $('#module').val();
                category = $('#category').val();
                from_date = toIso($('#from_date').val());
                to_date   = toIso($('#to_date').val());
                $('#tbl_journal_de').DataTable().ajax.reload(null, false);
            });
            $(".btn_excel").on("click", function() {
                let query = {
                    branch_id: $("#branch_id").val(),
                    from_date: $("#from_date").val(),
                    to_date: $("#to_date").val(),
                    module: $("#module").val(),
                    category: $("#category").val(),
                };
                var url = "{{URL::to('admin/mkt-report/journal-de/download')}}?" + $.param(query)
                window.location = url;
            });
            dataTables();
        });

        function dataTables() {
            if ($.fn.DataTable.isDataTable('#tbl_journal_de')) {
                $('#tbl_journal_de').DataTable().destroy();
            }
            $('#tbl_journal_de').DataTable({
                deferLoading: false,
                searchDelay: 700,
                pageLength: 10,
                destroy: true,
                processing: true,
                serverSide: true,
                order: [[0, 'desc']],
                lengthMenu: [ [10, 25, 50, 100], [10, 25, 50, 100] ],
                ajax: {
                    url: '{{ URL("admin/mkt-report/journal-de") }}',
                    type: 'GET',
                    data: function (d) {
                        d.branch_id = $('#branch_id').val();
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();
                        d.module = $('#module').val();
                        d.category = $('#category').val();
                    },
                },
                columns: [
                    {
                        data: 'Branch',
                        name: 'Branch',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'TransactionDate',
                        name: 'TransactionDate',
                        orderable: false,
                        searchable: false,
                    },
                    { 
                        data: 'ID', 
                        name: 'ID',
                    },
                    { 
                        data: 'Description', 
                        name: 'Description',
                    },
                    { 
                        data: 'CategoryID', 
                        name: 'CategoryID',
                    },
                    { 
                        data: 'GL_KEYS', 
                        name: 'GL_KEYS',
                    },
                    { 
                        data: 'Currency', 
                        name: 'Currency',
                    },
                    { 
                        data: 'DebitCredit', 
                        name: 'DebitCredit',
                    },
                    { 
                        data: 'Amount', 
                        name: 'Amount',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        }
                    },
                    { 
                        data: 'PrevBalance', 
                        name: 'PrevBalance',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        }
                    },
                    { 
                        data: 'Module', 
                        name: 'Module',
                    },
                    { 
                        data: 'Transaction', 
                        name: 'Transaction',
                    },
                    { 
                        data: 'Reference', 
                        name: 'Reference',
                    },
                    { 
                        data: 'LCYAmount', 
                        name: 'LCYAmount',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        }
                    },
                    { 
                        data: 'LCYPrevBalance', 
                        name: 'LCYPrevBalance',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        }
                    },
                    { 
                        data: 'UserReference', 
                        name: 'UserReference',
                    },
                    { 
                        data: 'Account', 
                        name: 'Account',
                    },
                    { 
                        data: 'CustomerID', 
                        name: 'CustomerID',
                    },
                    { 
                        data: 'Status', 
                        name: 'Status',
                    },
                    { 
                        data: 'Inputter', 
                        name: 'Inputter',
                    },
                    { 
                        data: 'Createdon', 
                        name: 'Createdon',
                    },
                    { 
                        data: 'Authorizer', 
                        name: 'Authorizer',
                    },
                    { 
                        data: 'Authorizeon', 
                        name: 'Authorizeon',
                    }
                ],
            });
            $('#tbl_journal_de').on('processing.dt', function (e, settings, processing) {
                if (processing) {
                    $('#loading-overlay').show();
                } else {
                    $('#loading-overlay').hide();
                }
            });
        }
    </script>
@endsection