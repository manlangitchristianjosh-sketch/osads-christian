@extends('layouts.app')
@section('title', 'Annual Accreditation')

@section('content')
<div class="card" style="max-width:650px;">
  <h3 style="margin-bottom:14px;color:#0f2c4c;">Organization Information</h3>
  <form method="POST" action="{{ route('accreditation.store') }}" enctype="multipart/form-data">
    @csrf
    <label>Organization Name</label>
    <input type="text" value="{{ $org->name }}" readonly>

    <label>Academic Year</label>
    <select name="academic_year">
      <option value="2026 - 2027">2026 - 2027</option>
      <option value="2025 - 2026">2025 - 2026</option>
    </select>

    <label>Constitution and By-Laws</label>
    <input type="file" name="constitution">

    <label>List of Organization Officers</label>
    <input type="file" name="officers">

    <label>Annual Action Plan</label>
    <input type="file" name="action_plan">

    <button type="submit" class="btn">Submit Application</button>
    <button type="reset" class="btn-outline">Cancel</button>
  </form>
</div>
@endsection