@extends('layouts.app')

@section('title', 'Contact GB Handyman Solutions | Free Estimates in Kent, Auburn, Seattle WA')
@section('meta_title', 'Contact Us | Handyman Services in Kent, Auburn, Seattle & Beyond')
@section('meta_description', '📞 Contact GB Handyman Solutions for free estimates. Call 202-460-1753, email
    gbhandymanllc@yahoo.com, or visit our Kent base. Serving 20+ cities across Western Washington.')
@section('meta_keywords', 'contact handyman, handyman phone number, handyman Kent WA, free estimate handyman, handyman
    near me, local handyman')
@section('canonical', route('contact'))
@push('schema')
    @include('partials.schema-breadcrumb', ['crumbs' => ['Home' => url('/'), 'Contact' => route('contact')]])
@endpush


@section('content')
   @include('facility')
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            // Contact Form Component
            Alpine.data('contactForm', () => ({
                formData: {
                    name: '',
                    email: '',
                    phone: '',
                    service: '',
                    message: '',
                    contactMethod: 'email'
                },
                errors: {},
                isSubmitting: false,
                showSuccess: false,
                successMessage: '',
                
                submitForm() {
                    this.errors = {};
                    this.isSubmitting = true;
                    
                    // Basic validation
                    if (!this.formData.name) this.errors.name = 'Name is required';
                    if (!this.formData.email) this.errors.email = 'Email is required';
                    else if (!this.validateEmail(this.formData.email)) this.errors.email = 'Invalid email format';
                    
                    if (Object.keys(this.errors).length > 0) {
                        this.isSubmitting = false;
                        return;
                    }
                    
                    // Simulate form submission
                    setTimeout(() => {
                        this.isSubmitting = false;
                        this.showSuccess = true;
                        this.successMessage = 'Thank you! We\'ll contact you within 24 hours.';
                        
                        // Reset form
                        this.formData = {
                            name: '',
                            email: '',
                            phone: '',
                            service: '',
                            message: '',
                            contactMethod: 'email'
                        };
                        
                        // Hide success message after 5 seconds
                        setTimeout(() => {
                            this.showSuccess = false;
                        }, 5000);
                    }, 1500);
                },
                
                validateEmail(email) {
                    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
                }
            }));

            // Business Hours Component
            Alpine.data('businessHours', () => ({
                get currentTime() {
                    return new Date();
                },
                
                get isOpen() {
                    const now = new Date();
                    const day = now.getDay(); // 0 = Sunday, 1 = Monday, etc.
                    const hour = now.getHours();
                    const minutes = now.getMinutes();
                    const timeValue = hour + minutes / 60;
                    
                    // Sunday (emergency only)
                    if (day === 0) return false;
                    
                    // Saturday 8am-4pm
                    if (day === 6) return timeValue >= 8 && timeValue < 16;
                    
                    // Weekdays 7am-8pm
                    return timeValue >= 7 && timeValue < 20;
                },
                
                get statusMessage() {
                    const now = new Date();
                    const options = { weekday: 'long', hour: 'numeric', minute: 'numeric' };
                    const timeStr = now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
                    
                    return `${timeStr} on ${now.toLocaleDateString('en-US', { weekday: 'long' })}`;
                }
            }));
        });
    </script>
@endpush