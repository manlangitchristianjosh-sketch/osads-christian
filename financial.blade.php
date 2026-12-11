@extends('layouts.app')
@section('title', 'Financial Statement and Liquidation')

@section('content')
<div class="card" style="max-width:650px;">
  <form method="POST" action="{{ route('financial.store') }}" enctype="multipart/form-data">
    @csrf
    <label>Activity Name</label>
    <input type="text" name="activity_name" placeholder="Leadership Development Seminar" required>

    <label>Funds Received (₱)</label>
    <input type="number" step="0.01" id="funds" name="funds_received" value="10000.00" required>

    <label>Expenses (₱)</label>
    <input type="number" step="0.01" id="expenses" name="expenses" value="8500.00" required>

    <label>Remaining Balance (₱)</label>
    <input type="text" id="balance" value="1500.00" readonly style="background:#f8fafc;font-weight:600;">

    <label>Receipts / Supporting Document</label>
    <input type="file" name="receipt">

    <button type="submit" class="btn">Submit Report</button>
    <button type="reset" class="btn-outline">Cancel</button>
  </form>
</div>

<script>
  const f = document.getElementById('funds'), e = document.getElementById('expenses'), b = document.getElementById('balance');
  const calc = () => b.value = ((parseFloat(f.value)||0) - (parseFloat(e.value)||0)).toFixed(2);
  f.addEventListener('input', calc);
  e.addEventListener('input', calc);
</script>
@endsection