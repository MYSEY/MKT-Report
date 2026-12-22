@extends('layouts.admin')
@section('content')
    <div class="row mb-2">
        <div class="col-md-6">
            <h3 class="">Commercial Owner Data Upload</h3>
        </div>
    </div>
    <div class="card mb-2">
        <div class="card-body">
            <div class="row filter-btn">
                <div class="col-sm-3 col-md-3">
                    <div class="form-group">
                        <input type="text" class="form-control datepicker btn-filter"  name="from_date" id="from_date" value="{{ \Carbon\Carbon::now()->startOfMonth()->format('d-m-Y') }}" placeholder="From Date" readonly style="background-color: #fff;">
                    </div>
                </div>
                <div class="col-sm-3 col-md-3">
                    <div class="form-group">
                        <input type="text" class="form-control datepicker btn-filter" name="to_date" id="to_date" value="{{ \Carbon\Carbon::now()->endOfMonth()->format('d-m-Y') }}" placeholder="To Date" readonly style="background-color: #fff;">
                    </div>
                </div>
                <div class="col-sm-3 col-md-3 col-lg-3 col-xl-3">
                    <div class="form-group">
                        <select class="select2 form-control" id="branch_id" data-select2-id="select2-data-2-c0n2" name="branch_id">
                            <option value="" data-select2-id="select2-data-2-c0n2">All Branch</option>
                            @foreach ($branch as $item)
                                <option value="{{ $item->ID }}">
                                    {{ Helper::getLang() == 'en' ? $item->Description : $item->LocalDescription }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-sm-3 col-md-3 col-lg-3 col-xl-3">
                    <div class="float-right">
                        <button type="button" class="btn btn-sm btn-outline-secondary btn-search mr-1" data-dismiss="modal" id="icon-search-download-reload">
                            <span class="btn-txt"><i class="fal fa-search"></i></span>
                            Search
                            <span class="loading-icon" style="display: none"><i class="fa fa-spinner fa-spin"></i></span>
                        </button>
                        @if(Auth::user()->can('Loan Contract Export'))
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
                Commercial Owner Data Upload
            </h2>
        </div>
        <div class="panel-container show">
            <div class="panel-content">
                <div class="table-responsive">
                    <table id="tbl_loan_contract" class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>RecordNumber</th>
                                <th>CompanyRegistrationNumber</th>
                                <th>CreditorID</th>
                                <th>ProductType</th>
                                <th>AccountNumber</th>
                                <th>OwnerType</th>
                                <th>IndividualCommercialType</th>
                                <th>Position</th>
                                <th>ShareholderPercentage</th>
                                <th>AppointedDate</th>
                                <th>CessationDate</th>
                                <th>IDType1</th>
                                <th>IDNumber1</th>
                                <th>IDExpiryDate1</th>
                                <th>IDType2</th>
                                <th>IDNumber2</th>
                                <th>IDExpiryDate2</th>
                                <th>DateofBirthIncorporationDate</th>
                                <th>FamilyNameENG</th>
                                <th>FirstNameENG</th>
                                <th>CompanyNameENG</th>
                                <th>FamilyNameKHM</th>
                                <th>FirstNameKHM</th>
                                <th>CompanyNameKHM</th>
                                <th>Gender</th>
                                <th>NationalityCodeorCountryofIncorporation</th>
                                <th>AddressType1</th>
                                <th>Country1</th>
                                <th>Province1</th>
                                <th>District1</th>
                                <th>Commune1</th>
                                <th>Village1</th>
                                <th>AddressLine1Field1ENG</th>
                                {{-- <th>AddressLine1Field1KHM</th>
                                <th>AddressType2</th>
                                <th>Country2</th>
                                <th>Province2</th>
                                <th>District2</th>
                                <th>Commune2</th>
                                <th>Village2</th>
                                <th>AddressLine2Field1ENG</th>
                                <th>AddressLine2Field1KHM</th>
                                <th>ContactNumberType1</th>
                                <th>ContactNumberCountryCode1</th>
                                <th>ContactNumberAreaCode1</th>
                                <th>ContactNumberPhoneNumber1</th>
                                <th>ContactNumberType2</th>
                                <th>ContactNumberCountryCode2</th>
                                <th>ContactNumberAreaCode2</th>
                                <th>ContactNumberPhoneNumber2</th> --}}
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
        $(function(){
            $('.btn-search').on('click', function () {
                $('#loading-overlay').hide();
                branch_id = $('#branch_id').val();
                from_date = toIso($('#from_date').val());
                to_date   = toIso($('#to_date').val());
                $('#tbl_loan_contract').DataTable().ajax.reload(null, false);
            });
            $('.btn_excel').on('click', function () {
                const query = {
                    branch_id: $('#branch_id').val(),
                    from_date: toIso($('#from_date').val()),
                    to_date: toIso($('#to_date').val()),
                };
                const url = "{{ route('admin/mkt-report/loan-contract.download') }}?" + $.param(query);
                window.location.href = url;
            });
            dataTables();
        });

        function dataTables() {
            if ($.fn.DataTable.isDataTable('#tbl_loan_contract')) {
                $('#tbl_loan_contract').DataTable().destroy();
            }
            $('#tbl_loan_contract').DataTable({
                pageLength: 10,
                destroy: true,
                processing: true,
                serverSide: true,
                order: [[0, 'desc']],
                lengthMenu: [ [10, 25, 50, 100], [10, 25, 50, 100] ],
                ajax: {
                    url: '{{ URL("admin/mkt-report/cbc/commercial/owner") }}',
                    type: 'GET',
                    data: function (d) {
                        d.branch_id = $('#branch_id').val();
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();
                    },
                },
                columns: [
                    {
                        data: null,
                        name: 1,
                        orderable: false,
                        searchable: false,
                        render: function () {
                            return '1';
                        }
                    },
                    {
                        data: 'CompanyRegistrationNumber',
                        name: 'CompanyRegistrationNumber',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: null,
                        name: '212',
                        orderable: false,
                        searchable: false,
                        render: function () {
                            return '212';
                        }
                    },
                    {
                        data: 'null',
                        name: 'ProductType',
                        orderable: false,
                        searchable: false,
                        render: function () {
                            return 'WCL';
                        }
                    },
                    {
                        data: 'AccountNumber',
                        name: 'AccountNumber',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'null',
                        name: 'OwnerType',
                        orderable: false,
                        searchable: false,
                        render: function () {
                            return 'I';
                        }
                    },
                    {
                        data: 'IndividualCommercialType',
                        name: 'IndividualCommercialType',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'PositionDescription',
                        name: 'PositionDescription',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'ShareholderPercentage',
                        name: 'ShareholderPercentage',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'AppointedDate',
                        name: 'AppointedDate',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'CessationDate',
                        name: 'CessationDate',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'IDType1',
                        name: 'IDType1',
                        orderable: false,
                        searchable: false,
                    },
                    {       
                        data: 'IDNumber1',
                        name: 'IDNumber1',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'IDExpiryDate1',
                        name: 'IDExpiryDate1',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'IDType2',
                        name: 'IDType2',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'IDNumber2',
                        name: 'IDNumber2',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'IDExpiryDate2',
                        name: 'IDExpiryDate2',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'DateofBirthIncorporationDate',
                        name: 'DateofBirthIncorporationDate',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'FamilyNameENG',
                        name: 'FamilyNameENG',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'FirstNameENG',
                        name: 'FirstNameENG',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'CompanyNameENG',
                        name: 'CompanyNameENG',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'FamilyNameKHM',
                        name: 'FamilyNameKHM',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'FirstNameKHM',
                        name: 'FirstNameKHM',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'CompanyNameKHM',
                        name: 'CompanyNameKHM',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'Gender',
                        name: 'Gender',
                        orderable: false,
                        searchable: false,
                        render: function (data, type, row) {
                            if (row.Gender === 'Male') {
                                return 'M';
                            } else if (row.Gender === 'Female') {
                                return 'F';
                            } else {
                                return '';
                            }
                        }
                    },
                    {
                        data: 'null',
                        name: 'NationalityCodeorCountryofIncorporation',
                        orderable: false,
                        searchable: false,
                        render: function () {
                            return 'KHM';
                        }
                    },
                    {
                        data: 'RESID',
                        name: 'RESID',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'Country1',
                        name: 'Country1',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'Province1',
                        name: 'Province1',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'District1',
                        name: 'District1',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'Commune1',
                        name: 'Commune1',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'Village1',
                        name: 'Village1',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'null',
                        name: 'AddressLine1Field1ENG',
                        orderable: false,
                        searchable: false,
                        render: function (data, type, row) {
                            return (row.ProvinceNameENG || '') + ' , ' + (row.DistrictNameENG || '') + ' , ' + (row.CommuneNameENG || '') + ' , ' + (row.VillageNameENG || '');
                        }
                    },
                ],
            });
            $('#tbl_loan_contract').on('processing.dt', function (e, settings, processing) {
                if (processing) {
                    $('#loading-overlay').show();
                } else {
                    $('#loading-overlay').hide();
                }
            });
        }
    </script>
@endsection