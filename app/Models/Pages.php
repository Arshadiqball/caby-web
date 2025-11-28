<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Pages extends Model
{

    protected $fillable = ['identifier', 'content', 'status'];
    public const IDENTIFIERS = [
        'about-us'             => 'About Us',
        'terms-and-conditions' => 'Terms and Conditions',
        'privacy-policy'       => 'Privacy Policy',
        'contact-details'      => 'Contact Details',
        'faqs'                 => 'FAQs',
        'emergency-assistance' => 'Emergency Assistance',
        'report-safety-issues' => 'Report Safety Issues',
        'share-my-trip'        => 'Share My Trip',
        'safety-center'        => 'Safety Center',
    ];

}
