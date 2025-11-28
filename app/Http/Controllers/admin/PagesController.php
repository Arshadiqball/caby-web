<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pages;
use HTMLPurifier;
use HTMLPurifier_Config;
class PagesController extends Controller
{
    public function index($identifier){
        $page_heading = Pages::IDENTIFIERS[$identifier];
        $content      = "";
        $status       = "";
        $page         = Pages::where("identifier", $identifier)->first();
        if(!empty($page)){
            $content = $page->content;
            $status   = $page->status;
        }
        return view('admin.pages.show', compact('page_heading', 'content', 'status', 'identifier'));
    }

    public function store(Request $request, $identifier)
    {
        $request->validate([
            'content' => 'required|string',
            'status'  => 'required'
        ]);

        $config = HTMLPurifier_Config::createDefault();
        $page         = Pages::where("identifier", $identifier)->first();
        if(empty($page)){
            $page = new Pages();
            $page->identifier = $identifier;
        }
        // Configure allowed HTML tags and attributes
        // Allowing basic tags like paragraphs, images, lists, and links
        /*$config->set('HTML.Allowed', 'p,b,i,a[href],img[src,alt,width,height],ul,ol,li,br');
        $config->set('HTML.AllowedElements', array('p', 'b', 'i', 'u', 'em', 'strong', 'a', 'br', 'ul', 'ol', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'code', 'pre', 'img'));*/
        //$config->set('HTML.AllowedAttributes', array('a' => 'href', 'img' => 'src, alt, width, height'));
        $config->set('HTML.Allowed', 'p,b,i,u,a[href],img[src|alt|width|height],ul,ol,li, figure');
        $config->set('HTML.AllowedAttributes', 'img.src, img.alt, img.width, img.height');
        $config->set('URI.AllowedSchemes', [
            'http' => true,
            'https' => true,
            'ftp' => true,
            'mailto' => true,
            'data' => true,  // Allow data URIs if you're using base64 encoded images
        ]);
        $purifier = new HTMLPurifier($config);

        // Sanitize the HTML content
        $sanitizedContent = $purifier->purify($request->input('content'));

       
        $page->content    = $sanitizedContent;
        $page->status     = $request->input('status');
        $page->save();
        return redirect()->route('admin.pages.show', ['identifier'=> $identifier])->with('success', 'Page saved successfully!');


    }

    public function uploadImage(Request $request){

    }
}
