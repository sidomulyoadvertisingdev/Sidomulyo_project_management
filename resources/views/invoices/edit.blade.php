@extends('layouts.app')

@section('content')
<h1>Edit Invoice</h1>

<form action="{{ route('invoices.update', $invoice->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label>Project</label>
        <select name="project_id" required>
            @foreach($projects as $project)
                <option value="{{ $project->id }}" @if($invoice->project_id == $project->id) selected @endif>
                    {{ $project->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label>Invoice Number</label>
        <input type="text" name="invoice_number" value="{{ $invoice->invoice_number }}" required>
    </div>

    <div>
        <label>Amount</label>
        <input type="number" name="amount" step="0.01" value="{{ $invoice->amount }}" required>
    </div>

    <div>
        <label>Issue Date</label>
        <input type="date" name="issue_date" value="{{ $invoice->issue_date->format('Y-m-d') }}" required>
    </div>

    <div>
        <label>Due Date</label>
        <input type="date" name="due_date" value="{{ $invoice->due_date->format('Y-m-d') }}" required>
    </div>

    <div>
        <label>Status</label>
        <select name="status" required>
            <option value="unpaid" @if($invoice->status == 'unpaid') selected @endif>Unpaid</option>
            <option value="paid" @if($invoice->status == 'paid') selected @endif>Paid</option>
            <option value="overdue" @if($invoice->status == 'overdue') selected @endif>Overdue</option>
        </select>
    </div>

    <button type="submit">Update</button>
</form>
@endsection
