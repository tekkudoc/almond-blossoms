<?php

use App\Mail\NewInquiry;
use App\Models\Inquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

function inquiryPayload(array $overrides = []): array
{
    return array_merge([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => 'jane@example.com',
        'phone' => '07123 456789',
        'event_location' => 'London',
        'event_type' => 'Wedding',
        'event_date' => '2027-06-12',
        'guest_numbers' => '120',
        'approximate_budget' => '£20,000',
        'found_us_via' => 'Instagram',
        'message' => 'We would love your help planning our day.',
    ], $overrides);
}

test('a new inquiry is saved and emailed to the inquiry address', function () {
    Mail::fake();
    config(['mail.inquiry_to' => 'hello@almond-blossoms.com']);

    $this->post(route('contact.store'), inquiryPayload())->assertRedirect();

    $inquiry = Inquiry::sole();

    Mail::assertSent(NewInquiry::class, function (NewInquiry $mail) use ($inquiry) {
        return $mail->inquiry->is($inquiry)
            && $mail->hasTo('hello@almond-blossoms.com')
            && $mail->hasReplyTo('jane@example.com');
    });
});

test('the inquiry email renders the inquiry details', function () {
    $inquiry = Inquiry::create(inquiryPayload());

    (new NewInquiry($inquiry))
        ->assertHasSubject('New inquiry from Jane Doe')
        ->assertSeeInHtml('jane@example.com')
        ->assertSeeInHtml('We would love your help planning our day.')
        ->assertSeeInHtml(route('inquiries.index'));
});

test('the inquiry is still saved when the email fails to send', function () {
    Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP down'));

    $this->post(route('contact.store'), inquiryPayload())
        ->assertRedirect()
        ->assertSessionHas('success');

    expect(Inquiry::count())->toBe(1);
});
