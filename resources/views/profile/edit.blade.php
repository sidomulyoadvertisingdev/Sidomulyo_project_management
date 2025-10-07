@extends('layouts.app')

@section('content')
<style>
  body {
      background: #ffffff; /* Putih polos */
      font-family: 'Poppins', sans-serif;
  }

  .profile-container {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
      padding: 2rem 2.5rem;
      max-width: 900px;
      margin: 2rem auto;
  }

  h1 {
      color: #000;
      font-size: 1.8rem;
      font-weight: 700;
      text-align: center;
      margin-bottom: 2rem;
  }

  h2 {
      color: #000;
      font-size: 1.3rem;
      font-weight: 600;
      margin-bottom: 1rem;
  }

  input {
      border: 1px solid #ccc;
      border-radius: 9999px;
      padding: 10px 18px;
      width: 100%;
      color: #000;
      background: #fff;
      transition: all 0.3s ease;
  }

  input:focus {
      outline: none;
      border-color: #4fc3f7;
      box-shadow: 0 0 8px rgba(79, 195, 247, 0.4);
  }

  label {
      color: #000;
      font-weight: 500;
      font-size: 0.9rem;
      display: block;
      margin-bottom: 0.3rem;
  }

  button {
      background: #4fc3f7;
      color: #fff;
      font-weight: 600;
      padding: 10px 20px;
      border: none;
      border-radius: 9999px;
      cursor: pointer;
      transition: all 0.3s ease;
  }

  button:hover {
      background: #03a9f4;
      transform: scale(1.05);
      box-shadow: 0 0 15px rgba(3, 169, 244, 0.6);
  }

  .text-danger {
      color: #d32f2f;
  }

  hr {
      border: none;
      border-top: 1px solid #e0e0e0;
      margin: 2rem 0;
  }
</style>

<div class="profile-container">

    <h1>👤 Edit Profil</h1>

    {{-- Form Update Profile --}}
    @include('profile.partials.update-profile-information-form')

    <hr>

    {{-- Form Update Password --}}
    @include('profile.partials.update-password-form')

    <hr>

    {{-- Form Hapus Akun --}}
    @include('profile.partials.delete-user-form')

</div>
@endsection
