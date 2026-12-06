<?php
namespace App\Services;
use Illuminate\Validation\ValidationException;
class PublicUrl { public static function assertSafe(string $url): void { $host=strtolower(parse_url($url,PHP_URL_HOST)??''); if($host===''||str_contains($url,'@'))self::reject(); $ips=filter_var($host,FILTER_VALIDATE_IP)?[$host]:array_merge(gethostbynamel($host)?:[],array_map(fn($r)=>$r['ipv6']??'',dns_get_record($host,DNS_AAAA)?:[])); if(!$ips)self::reject(); foreach($ips as $ip)if(!filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_NO_PRIV_RANGE|FILTER_FLAG_NO_RES_RANGE))self::reject(); } private static function reject(): never { throw ValidationException::withMessages(['links'=>'That link does not resolve to a public web address.']); } }
