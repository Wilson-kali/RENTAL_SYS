@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
<div class="container-fluid">
    @include('layouts.partials.flashmsg')
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title"><i class="fas fa-file-invoice"></i> Bulk Invoice Generator</h5>
        </div>
        <div class="card-body">
            <!-- Step 1: Invoice Configuration -->
            <div id="step1" class="invoice-step">
                <h6 class="text-primary">Step 1: Configure Invoice Details</h6>
                <form id="invoiceConfigForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-4">
                            <label>Invoice Type</label>
                            <select class="form-control" id="invoiceType" required>
                                <option value="">Select Type</option>
                                <option value="rent">Rent</option>
                                <option value="water">Water Bill</option>
                                <option value="garbage">Garbage</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="security">Security</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Month</label>
                            <select class="form-control" id="invoiceMonth" required>
                                <option value="">Select Month</option>
                                <option value="1">January</option>
                                <option value="2">February</option>
                                <option value="3">March</option>
                                <option value="4">April</option>
                                <option value="5">May</option>
                                <option value="6">June</option>
                                <option value="7">July</option>
                                <option value="8">August</option>
                                <option value="9">September</option>
                                <option value="10">October</option>
                                <option value="11">November</option>
                                <option value="12">December</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Year</label>
                            <select class="form-control" id="invoiceYear" required>
                                <option value="">Select Year</option>
                                @for($i = date('Y'); $i >= date('Y')-2; $i--)
                                    <option value="{{$i}}" {{$i == date('Y') ? 'selected' : ''}}>{{$i}}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <br>
                    <button type="button" class="btn btn-primary" onclick="getPreview()">
                        <i class="fas fa-search"></i> Preview Tenants
                    </button>
                </form>
            </div>

            <!-- Step 2: Tenant Preview -->
            <div id="step2" class="invoice-step" style="display: none;">
                <hr>
                <h6 class="text-primary">Step 2: Select Tenants to Invoice</h6>
                <div class="alert alert-info">
                    <strong>Description:</strong> <span id="invoiceDescription"></span>
                </div>
                
                <div class="mb-3">
                    <button type="button" class="btn btn-sm btn-success" onclick="selectAll()">Select All</button>
                    <button type="button" class="btn btn-sm btn-warning" onclick="deselectAll()">Deselect All</button>
                    <span class="ml-3"><strong>Selected:</strong> <span id="selectedCount">0</span> tenants</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="tenantsTable">
                        <thead>
                            <tr>
                                <th width="50">
                                    <input type="checkbox" id="selectAllCheckbox" onchange="toggleAll()">
                                </th>
                                <th>Tenant Name</th>
                                <th>ID No</th>
                                <th>Apartment</th>
                                <th>Unit</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody id="tenantsTableBody">
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <button type="button" class="btn btn-secondary" onclick="backToStep1()">
                        <i class="fas fa-arrow-left"></i> Back
                    </button>
                    <button type="button" class="btn btn-success" onclick="processInvoices()" id="processBtn" disabled>
                        <i class="fas fa-file-invoice-dollar"></i> Generate Invoices
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let tenantsData = [];
let selectedTenants = [];

function getPreview() {
    const type = document.getElementById('invoiceType').value;
    const month = document.getElementById('invoiceMonth').value;
    const year = document.getElementById('invoiceYear').value;

    if (!type || !month || !year) {
        alert('Please fill all fields');
        return;
    }

    fetch('{{ url("bulk-invoice-preview") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ type, month, year })
    })
    .then(response => response.json())
    .then(data => {
        if (data.tenants.length === 0) {
            alert('No tenants found for invoicing in the selected period');
            return;
        }
        
        tenantsData = data.tenants;
        document.getElementById('invoiceDescription').textContent = data.description;
        populateTenantsTable(data.tenants, data.type);
        document.getElementById('step2').style.display = 'block';
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error loading preview');
    });
}

function populateTenantsTable(tenants, type) {
    const tbody = document.getElementById('tenantsTableBody');
    tbody.innerHTML = '';
    
    tenants.forEach((tenant, index) => {
        const amount = type === 'rent' ? tenant.rent : 200;
        const row = `
            <tr>
                <td>
                    <input type="checkbox" class="tenant-checkbox" value="${index}" onchange="updateSelection()">
                </td>
                <td>${tenant.first_name} ${tenant.last_name}</td>
                <td>${tenant.id_no}</td>
                <td>${tenant.apt_name}</td>
                <td>${tenant.unit_name}</td>
                <td>Ksh ${parseFloat(amount).toLocaleString()}</td>
            </tr>
        `;
        tbody.innerHTML += row;
    });
}

function toggleAll() {
    const selectAll = document.getElementById('selectAllCheckbox').checked;
    const checkboxes = document.querySelectorAll('.tenant-checkbox');
    checkboxes.forEach(cb => cb.checked = selectAll);
    updateSelection();
}

function selectAll() {
    document.getElementById('selectAllCheckbox').checked = true;
    toggleAll();
}

function deselectAll() {
    document.getElementById('selectAllCheckbox').checked = false;
    toggleAll();
}

function updateSelection() {
    const checkboxes = document.querySelectorAll('.tenant-checkbox:checked');
    const count = checkboxes.length;
    document.getElementById('selectedCount').textContent = count;
    document.getElementById('processBtn').disabled = count === 0;
    
    selectedTenants = Array.from(checkboxes).map(cb => {
        const index = parseInt(cb.value);
        return tenantsData[index];
    });
}

function backToStep1() {
    document.getElementById('step2').style.display = 'none';
    selectedTenants = [];
    document.getElementById('selectedCount').textContent = '0';
}

function processInvoices() {
    if (selectedTenants.length === 0) {
        alert('Please select at least one tenant');
        return;
    }

    const type = document.getElementById('invoiceType').value;
    const month = document.getElementById('invoiceMonth').value;
    const year = document.getElementById('invoiceYear').value;
    const description = document.getElementById('invoiceDescription').textContent;

    document.getElementById('processBtn').disabled = true;
    document.getElementById('processBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

    fetch('{{ url("process-bulk-invoice") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            selected_tenants: selectedTenants,
            type: type,
            month: month,
            year: year,
            description: description
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            window.location.href = '{{ url("invoicelist") }}';
        } else {
            alert('Error processing invoices');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error processing invoices');
    })
    .finally(() => {
        document.getElementById('processBtn').disabled = false;
        document.getElementById('processBtn').innerHTML = '<i class="fas fa-file-invoice-dollar"></i> Generate Invoices';
    });
}
</script>

<style>
.invoice-step {
    margin-bottom: 20px;
}
.table th {
    background-color: #f8f9fa;
}
</style>
@endsection