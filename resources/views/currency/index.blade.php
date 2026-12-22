@extends('layouts.admin')
@section('content')
    <div class="row mb-2">
        <div class="col-md-6">
            <h3 class="">Currency DE Report</h3>
        </div>
    </div>
    <div class="card mb-2">
        <div class="card-body">
            <div class="row filter-btn">
                {{-- <div class="col-sm-3 col-md-3">
                    <div class="form-group">
                        <input type="text" class="form-control datepicker btn-filter"  name="from_date" id="from_date" value="" placeholder="From Date" readonly style="background-color: #fff;">
                    </div>
                </div>
                <div class="col-sm-3 col-md-3">
                    <div class="form-group">
                        <input type="text" class="form-control datepicker btn-filter" name="to_date" id="to_date" value="" placeholder="To Date" readonly style="background-color: #fff;">
                    </div>
                </div> --}}
                <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                    <div class="float-right">
                        @if(Auth::user()->can('Collection Export'))
                            <button type="button" class="btn btn-sm btn-info waves-effect waves-themed btn_excel mr-1" id="icon-search-download-reload">
                                <span class="btn-text-excel"><i class="fal fa-arrow-circle-down"></i></span>
                                Download
                                <span id="btn-text-loading-excel" style="display: none"><i class="fa fa-spinner fa-spin"></i></span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    {!! app('toastr')->message() !!}
    <div id="panel-1" class="panel">
        <div class="panel-hdr">
            <h2>
                Currency DE Report
            </h2>
        </div>
        <div class="panel-container show">
            <div class="panel-content">
                <div class="table-responsive">
                    <table id="tbl_currency" class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>Branch</th>
                                <th>Status</th>
                                <th>Curr</th>
                                <th>Inputter</th>
                                <th>Createdon</th>
                                <th>Authorizer</th>
                                <th>Authorizeon</th>
                                <th>ID</th>
                                <th>Currency</th>
                                <th>SystemDate</th>
                                <th>BuyRate</th>
                                <th>SellRate</th>
                                <th>MidRate</th>
                                <th>ReportingRate</th>
                                <th>OtherRate1</th>
                                <th>OtherRate2</th>
                                <th>OtherRate3</th>
                                <th>WFStatus</th>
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
        // let from_date = toIso($('#from_date').val());
        // let to_date   = toIso($('#to_date').val());
        // let branch_id = $('#branch_id').val();
        $(function(){
            // $('.btn-search').on('click', function () {
            //     $('#loading-overlay').hide();
            //     branch_id = $('#branch_id').val();
            //     from_date = toIso($('#from_date').val());
            //     to_date   = toIso($('#to_date').val());
            //     $('#tbl_currency').DataTable().ajax.reload(null, false);
            // });
            $('.btn_excel').on('click', function () {
                const query = {
                    branch_id: $('#branch_id').val(),
                    from_date: toIso($('#from_date').val()),
                    to_date: toIso($('#to_date').val()),
                };
                const url = "{{ route('currency-de.download') }}?" + $.param(query);
                window.location.href = url;
            });
            dataTables();
        });

        function dataTables() {
            if ($.fn.DataTable.isDataTable('#tbl_currency')) {
                $('#tbl_currency').DataTable().destroy();
            }
            $('#tbl_currency').DataTable({
                pageLength: 10,
                destroy: true,
                processing: true,
                serverSide: true,
                order: [[0, 'desc']],
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
                ajax: {
                    url: '{{ URL("admin/mkt-report/currency-de") }}',
                    type: 'GET',
                },
                columns: [
                    {
                        data: 'Branch',
                        name: 'Branch',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'Status',
                        name: 'Status',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'Curr',
                        name: 'Curr',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'Inputter',
                        name: 'Inputter',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'Createdon',
                        name: 'Createdon',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'Authorizer',
                        name: 'Authorizer',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'Authorizeon',
                        name: 'Authorizeon',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'ID',
                        name: 'ID',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'Currency',
                        name: 'Currency',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'SystemDate',
                        name: 'SystemDate',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'BuyRate',
                        name: 'BuyRate',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'SellRate',
                        name: 'SellRate',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'MidRate',
                        name: 'MidRate',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'ReportingRate',
                        name: 'ReportingRate',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'OtherRate1',
                        name: 'OtherRate1',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'OtherRate2',
                        name: 'OtherRate2',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'OtherRate3',
                        name: 'OtherRate3',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'WFStatus',
                        name: 'WFStatus',
                        orderable: false,
                        searchable: false,
                    },
                ],
            });
            $('#tbl_currency').on('processing.dt', function (e, settings, processing) {
                if (processing) {
                    $('#loading-overlay').show();
                } else {
                    $('#loading-overlay').hide();
                }
            });
        }
    </script>
@endsection