@extends('layouts.app')
@section('main')

<div style="min-height: 100vh; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; justify-content: center; align-items: center; padding: 20px;">
    <div style="background: white; padding: 50px; border-radius: 10px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); width: 100%; max-width: 450px;">
        
        <h1 style="text-align: center; color: #333; margin-bottom: 10px; font-size: 28px; font-weight: 700;">
            Registration Form
        </h1>
        <p style="text-align: center; color: #666; margin-bottom: 35px; font-size: 14px;">
            Please fill in your details below
        </p>

        @if (session('success'))
            <div style="background: #d4edda; color: #155724; padding: 12px 15px; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid #28a745; font-size: 14px;">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div style="background: #ffe6e6; color: #a94442; padding: 12px 15px; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid #d9534f; font-size: 14px;">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('form.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
            @csrf

            <!-- Name Field -->
            <div style="display: flex; flex-direction: column;">
                <label for="name" style="color: #333; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                    Full Name
                </label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    placeholder="Enter your full name"
                    value="{{ old('name') }}"
                    required
                    style="padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 5px; font-size: 14px; transition: all 0.3s ease; font-family: Arial, sans-serif;"
                    onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';"
                    onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none';"
                />
            </div>

            <!-- Email Field -->
            <div style="display: flex; flex-direction: column;">
                <label for="email" style="color: #333; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                    Email Address
                </label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="Enter your email"
                    value="{{ old('email') }}"
                    required
                    style="padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 5px; font-size: 14px; transition: all 0.3s ease; font-family: Arial, sans-serif;"
                    onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';"
                    onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none';"
                />
            </div>

            <!-- Major Field -->
            <div style="display: flex; flex-direction: column;">
                <label for="major" style="color: #333; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                    Major/Field of Study
                </label>
                <select 
                    id="major" 
                    name="major" 
                    required
                    style="padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 5px; font-size: 14px; transition: all 0.3s ease; font-family: Arial, sans-serif; cursor: pointer;"
                    onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';"
                    onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none';"
                >
                    <option value="">-- Select Your Major --</option>
                    <option value="computer_science" {{ old('major') === 'computer_science' ? 'selected' : '' }}>Computer Science</option>
                    <option value="engineering" {{ old('major') === 'engineering' ? 'selected' : '' }}>Engineering</option>
                    <option value="business" {{ old('major') === 'business' ? 'selected' : '' }}>Business</option>
                    <option value="medicine" {{ old('major') === 'medicine' ? 'selected' : '' }}>Medicine</option>
                    <option value="arts" {{ old('major') === 'arts' ? 'selected' : '' }}>Arts</option>
                    <option value="law" {{ old('major') === 'law' ? 'selected' : '' }}>Law</option>
                    <option value="other" {{ old('major') === 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                style="padding: 12px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: 600; cursor: pointer; transition: transform 0.2s ease, box-shadow 0.2s ease; margin-top: 10px;"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 25px rgba(102, 126, 234, 0.4)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';"
            >
                Submit
            </button>
        </form>

        <p style="text-align: center; color: #999; font-size: 13px; margin-top: 25px;">
            We respect your privacy. Your data will be kept secure.
        </p>
    </div>
</div>

@endsection