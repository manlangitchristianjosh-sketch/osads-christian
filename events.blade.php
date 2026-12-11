@extends('layouts.app')
@section('title', 'Activity Proposal and Event Clearance')

@section('content')
<div class="card" style="max-width:650px;">
  <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data">
    @csrf
    <label>Event Title</label>
    <input type="text" name="title" placeholder="Leadership Development Seminar" required>

    <label>Proposed Date</label>
    <input type="date" name="proposed_date" value="2026-12-15" required>

    <label>Venue</label>
    <input type="text" name="venue" placeholder="University Campus" required>

    <label>Objectives</label>
    <textarea name="objectives" rows="3" required>To develop leadership skills among students.</textarea>

    <label>Supporting Document</label>
    <input type="file" name="document">

    <button type="submit" class="btn">Submit Proposal</button>
    <button type="reset" class="btn-outline">Cancel</button>
  </form>
</div>
@endsection