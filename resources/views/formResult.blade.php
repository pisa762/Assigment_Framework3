@extends('layouts.app')
@section('main')

<div style="min-height: 100vh; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; justify-content: center; align-items: center; padding: 20px;">
    <div style="background: white; padding: 50px; border-radius: 10px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); width: 100%; max-width: 500px;">
        
        <div style="text-align: center; margin-bottom: 30px;">
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; margin: 0 auto 20px; display: flex; justify-content: center; align-items: center; color: white; font-size: 32px;">
                ✓
            </div>
            <h1 style="color: #333; margin-bottom: 10px; font-size: 28px; font-weight: 700;">
                Form Submitted Successfully!
            </h1>
            <p style="color: #666; margin-bottom: 30px; font-size: 14px;">
                Thank you for filling out our registration form
            </p>
        </div>

        <div style="background: #f8f9fa; padding: 25px; border-radius: 8px; margin-bottom: 25px;">
            <div style="margin-bottom: 20px;">
                <label style="color: #666; font-weight: 600; display: block; margin-bottom: 5px; font-size: 12px;">
                    Full Name
                </label>
                <p style="color: #333; font-size: 16px; margin: 0; font-weight: 500;">
                    {{ session('form_name') }}
                </p>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="color: #666; font-weight: 600; display: block; margin-bottom: 5px; font-size: 12px;">
                    Email Address
                </label>
                <p style="color: #333; font-size: 16px; margin: 0; font-weight: 500;">
                    {{ session('form_email') }}
                </p>
            </div>

            <div>
                <label style="color: #666; font-weight: 600; display: block; margin-bottom: 5px; font-size: 12px;">
                    Major/Field of Study
                </label>
                <p style="color: #333; font-size: 16px; margin: 0; font-weight: 500;">
                    {{ session('form_major') }}
                </p>
            </div>
        </div>

        <a href="{{ route('form.show') }}" style="display: block; text-align: center; padding: 12px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: 600; cursor: pointer; text-decoration: none; transition: transform 0.2s ease;">
            Fill Another Form
        </a>

        <p style="text-align: center; color: #999; font-size: 13px; margin-top: 25px;">
            You can fill another form anytime or contact us for more information.
        </p>
    </div>
</div>

@endsection
