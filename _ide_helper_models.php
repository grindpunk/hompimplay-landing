<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id_animal
 * @property string|null $animal_name
 * @property string|null $article_title
 * @property string|null $article_desc
 * @property string|null $animal_thumb
 * @property string|null $animal_img
 * @property string|null $animal_category
 * @property string|null $animal_code
 * @property string|null $info_brief
 * @property string|null $info_fact
 * @property string|null $info_name_ina
 * @property string|null $info_name_eng
 * @property string|null $info_name_lat
 * @property string|null $info_origin
 * @property string|null $info_habitat
 * @property string|null $info_ordo
 * @property string|null $info_fam
 * @property string|null $info_food
 * @property int|null $status_animal
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereAnimalCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereAnimalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereAnimalImg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereAnimalName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereAnimalThumb($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereArticleDesc($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereArticleTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereIdAnimal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereInfoBrief($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereInfoFact($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereInfoFam($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereInfoFood($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereInfoHabitat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereInfoNameEng($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereInfoNameIna($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereInfoNameLat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereInfoOrdo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereInfoOrigin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereStatusAnimal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Animal whereUpdatedAt($value)
 */
	class Animal extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_city
 * @property string|null $city_name
 * @property string|null $article_title
 * @property string|null $article_desc
 * @property string|null $city_thumb
 * @property string|null $city_img
 * @property string|null $city_category
 * @property string|null $city_code
 * @property int|null $status_city
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereArticleDesc($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereArticleTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereCityCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereCityCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereCityImg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereCityName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereCityThumb($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereIdCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereStatusCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereUpdatedAt($value)
 */
	class City extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_contact_customer
 * @property string|null $nama_customer
 * @property string|null $organisasi_customer
 * @property string|null $phone_customer
 * @property string|null $email_customer
 * @property string|null $pesan_customer
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactCustomer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactCustomer newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactCustomer query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactCustomer whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactCustomer whereEmailCustomer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactCustomer whereIdContactCustomer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactCustomer whereNamaCustomer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactCustomer whereOrganisasiCustomer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactCustomer wherePesanCustomer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactCustomer wherePhoneCustomer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactCustomer whereUpdatedAt($value)
 */
	class ContactCustomer extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_data_affiliate
 * @property int $id_user
 * @property string $nama_affiliator
 * @property string $kode_affiliator
 * @property string $nama_customer
 * @property int $jumlah_customer
 * @property numeric $jumlah_revenue
 * @property numeric $jumlah_komisi
 * @property int $status
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataAffiliate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataAffiliate newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataAffiliate query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataAffiliate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataAffiliate whereIdDataAffiliate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataAffiliate whereIdUser($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataAffiliate whereJumlahCustomer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataAffiliate whereJumlahKomisi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataAffiliate whereJumlahRevenue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataAffiliate whereKodeAffiliator($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataAffiliate whereNamaAffiliator($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataAffiliate whereNamaCustomer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataAffiliate whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataAffiliate whereUpdatedAt($value)
 */
	class DataAffiliate extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_island
 * @property string|null $island_name
 * @property string|null $article_title
 * @property string|null $article_desc
 * @property string|null $island_thumb
 * @property string|null $island_img
 * @property string|null $island_category
 * @property string|null $island_code
 * @property int|null $status_island
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Island newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Island newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Island query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Island whereArticleDesc($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Island whereArticleTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Island whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Island whereIdIsland($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Island whereIslandCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Island whereIslandCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Island whereIslandImg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Island whereIslandName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Island whereIslandThumb($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Island whereStatusIsland($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Island whereUpdatedAt($value)
 */
	class Island extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_jungle
 * @property string|null $jungle_name
 * @property string|null $article_title
 * @property string|null $article_desc
 * @property string|null $jungle_thumb
 * @property string|null $jungle_img
 * @property string|null $jungle_category
 * @property string|null $jungle_code
 * @property int|null $status_jungle
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jungle newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jungle newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jungle query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jungle whereArticleDesc($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jungle whereArticleTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jungle whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jungle whereIdJungle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jungle whereJungleCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jungle whereJungleCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jungle whereJungleImg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jungle whereJungleName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jungle whereJungleThumb($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jungle whereStatusJungle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jungle whereUpdatedAt($value)
 */
	class Jungle extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_maskot
 * @property string|null $maskot_name
 * @property string|null $article_title
 * @property string|null $article_desc
 * @property string|null $maskot_thumb
 * @property string|null $maskot_img
 * @property string|null $maskot_code
 * @property int|null $status_maskot
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Maskot newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Maskot newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Maskot query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Maskot whereArticleDesc($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Maskot whereArticleTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Maskot whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Maskot whereIdMaskot($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Maskot whereMaskotCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Maskot whereMaskotImg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Maskot whereMaskotName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Maskot whereMaskotThumb($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Maskot whereStatusMaskot($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Maskot whereUpdatedAt($value)
 */
	class Maskot extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_park
 * @property string|null $park_name
 * @property string|null $article_title
 * @property string|null $article_desc
 * @property string|null $park_thumb
 * @property string|null $park_img
 * @property string|null $park_category
 * @property string|null $park_code
 * @property int|null $status_park
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Park newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Park newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Park query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Park whereArticleDesc($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Park whereArticleTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Park whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Park whereIdPark($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Park whereParkCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Park whereParkCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Park whereParkImg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Park whereParkName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Park whereParkThumb($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Park whereStatusPark($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Park whereUpdatedAt($value)
 */
	class Park extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_payment_komisi_affiliate
 * @property int $id_user
 * @property string $nama_lengkap
 * @property string $nama_bank
 * @property string $no_rekening
 * @property numeric $jumlah_komisi
 * @property int $status
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentKomisiAffiliate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentKomisiAffiliate newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentKomisiAffiliate query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentKomisiAffiliate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentKomisiAffiliate whereIdPaymentKomisiAffiliate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentKomisiAffiliate whereIdUser($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentKomisiAffiliate whereJumlahKomisi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentKomisiAffiliate whereNamaBank($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentKomisiAffiliate whereNamaLengkap($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentKomisiAffiliate whereNoRekening($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentKomisiAffiliate whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentKomisiAffiliate whereUpdatedAt($value)
 */
	class PaymentKomisiAffiliate extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_planet
 * @property string|null $planet_name
 * @property string|null $article_title
 * @property string|null $article_desc
 * @property string|null $planet_thumb
 * @property string|null $planet_img
 * @property string|null $planet_category
 * @property string|null $planet_code
 * @property int|null $status_planet
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Planet newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Planet newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Planet query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Planet whereArticleDesc($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Planet whereArticleTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Planet whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Planet whereIdPlanet($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Planet wherePlanetCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Planet wherePlanetCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Planet wherePlanetImg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Planet wherePlanetName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Planet wherePlanetThumb($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Planet whereStatusPlanet($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Planet whereUpdatedAt($value)
 */
	class Planet extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $username
 * @property string|null $nama_member
 * @property string|null $email
 * @property string|null $password
 * @property string|null $google_id
 * @property string|null $no_hp
 * @property string|null $kode_qr
 * @property string|null $remember_token
 * @property int|null $account_type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAccountType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereGoogleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereKodeQr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereNamaMember($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereNoHp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUsername($value)
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_user_affiliator
 * @property int $id_user
 * @property string|null $nama_affiliator
 * @property string|null $kode_affiliator
 * @property string|null $email
 * @property string|null $no_hp
 * @property int|null $status
 * @property string|null $no_rekening
 * @property string|null $nama_bank
 * @property string|null $nama_rekening
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAffiliator newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAffiliator newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAffiliator query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAffiliator whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAffiliator whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAffiliator whereIdUser($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAffiliator whereIdUserAffiliator($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAffiliator whereKodeAffiliator($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAffiliator whereNamaAffiliator($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAffiliator whereNamaBank($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAffiliator whereNamaRekening($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAffiliator whereNoHp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAffiliator whereNoRekening($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAffiliator whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAffiliator whereUpdatedAt($value)
 */
	class UserAffiliator extends \Eloquent {}
}

