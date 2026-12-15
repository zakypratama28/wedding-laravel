@extends('layouts.dashboard')
@section('title', 'Edit Undangan Aqiqah')
@section('page_title', 'Edit Undangan Aqiqah')

@section('content')
@include('dashboard.aqiqah.partials.editor-nav', ['aqiqah' => $aqiqah])
@include('dashboard.aqiqah._form', ['aqiqah' => $aqiqah])
@endsection
