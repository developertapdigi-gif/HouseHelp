<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AcnExists implements Rule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    protected $apiKey;

    public function __construct()
    {        
        $this->apiKey = env('ABR_API_KEY') ?? '72b70995-6b75-42fb-bdd7-e3720b97c3b1';
    }
    public function passes($attribute, $value)
    {   
        
        $value = str_replace(' ', '', $value);
        try {              
            $response = Http::get("https://abr.business.gov.au/json/AcnDetails.aspx", [
                'acn' => $value,
                'guid' => $this->apiKey,
            ]); 

            $body = $response->body();            
            if(str_contains($body,'Active') && str_contains($body,$value)){
                return true;
            }else{   
                Log::info('ACN API response:', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);  
                /* second validate if it is a ABN*/  
                $response = Http::get("https://abr.business.gov.au/json/AbnDetails.aspx", [
                    'abn' => $value,
                    'guid' => $this->apiKey,
                ]);  
                Log::info('ABN/ACN API response:', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);  
                if ($response->failed()) {
                    return false;
                }
                $body = $response->body();
                if(str_contains($body,'Active') && str_contains($body,$value)){
                    return true;
                } 
            }

        } catch (\Exception $e) {           
            Log::error("Error during ACN/ABN validation: " . $e->getMessage());
            return false;
        }
    }
    public function message()
    {
        return 'The provided ACN/ABN is invalid or does not exist';
    }
}
