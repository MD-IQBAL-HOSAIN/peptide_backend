<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\CitationLibrary;
use App\Models\CMS;
use App\Models\ContactInfo;
use App\Models\PrecisionPeptide;
use App\Models\Product;
use App\Models\Researcher;
use App\Models\ResearchTypeProduct;
use App\Models\Scientific;
use App\Models\ScientificInsight;
use Illuminate\Http\Request;

class CmsControllerApi extends Controller
{
    /**
     * Retrieve all precision peptides.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            $cms = CMS::select([
                'title as title',
                'subtitle as subtitle',
                'description as description',
                'feture_one as button_text_one',
                'feture_two as button_text_two',
            ])
                ->where('id', 3)
                ->first();

            $precisionPeptides = PrecisionPeptide::all();

            // Merge data to create a single response
            $data = [
                'cms'                => $cms,
                'precision_peptides' => $precisionPeptides,
            ];

            // ৪️⃣ custom JSON response
            return jsonResponse(true, 'Precision Peptide data retrieved successfully', 200, $data);
        } catch (\Exception $e) {
            return jsonErrorResponse('Something went wrong while retrieving data', 500, [$e->getMessage()]);
        }
    }

    /**
     * Retrieve all prime pep synth.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function primePepSynth()
    {
        try {
            $prime_pep_synth = CMS::select(['title', 'subtitle', 'description', 'feture_one', 'feture_two', 'feture_three', 'image_one'])
                ->where('id', 1)
                ->first();

            return jsonResponse(
                true,
                'prime pep synth retrieved successfully',
                200,
                $prime_pep_synth
            );
        } catch (\Exception $e) {
            return jsonErrorResponse(
                'Something went wrong while retrieving prime pep synth',
                500,
                [$e->getMessage()]
            );
        }
    }

    /**
     * Retrieve all Scientific Reference.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function scientificReference()
    {
        try {
            $header_content = CMS::select(['title', 'description', 'image_one'])
                ->where('id', 2)
                ->first();

            $scientific_reference = Scientific::all();

            // Merge data to create a single response
            $data = [
                'header_content'       => $header_content,
                'scientific_reference' => $scientific_reference,
            ];

            return jsonResponse(
                true,
                'scientific reference retrieved successfully',
                200,
                $data
            );
        } catch (\Exception $e) {
            return jsonErrorResponse(
                'Something went wrong while retrieving scientific reference',
                500,
                [$e->getMessage()]
            );
        }
    }
    /**
     * Retrieve all Trusted Researcher
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function trustedResearcher()
    {
        try {
            $header_content = CMS::select(['title', 'subtitle'])
                ->where('id', 4)
                ->first();

            $researchers = Researcher::all();

            // Merge data to create a single response
            $data = [
                'header_content' => $header_content,
                'researchers'    => $researchers,
            ];

            return jsonResponse(
                true,
                'Trusted Researcher retrieved successfully',
                200,
                $data
            );
        } catch (\Exception $e) {
            return jsonErrorResponse(
                'Something went wrong while retrieving Trusted Researcher',
                500,
                [$e->getMessage()]
            );
        }
    }

    /**
     * Retrieve all Browse Product.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function browseProduct()
    {
        try {
            $browse_product = CMS::select([
                'title as title',
                'subtitle as subtitle',
                'feture_one as button_text',
            ])
                ->where('id', 5)
                ->first();

            return jsonResponse(
                true,
                'Browse Product CMS retrieved successfully !!',
                200,
                $browse_product
            );
        } catch (\Exception $e) {
            return jsonErrorResponse(
                'Something went wrong while retrieving Browse Product',
                500,
                [$e->getMessage()]
            );
        }
    }

    /**
     * Retrieve all Scientific Citation Library.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function scientificCitation()
    {
        try {
            $header_content =
            CMS::select([
                'title as page_title',
                'description as page_description',
                'subtitle as content_title',
                'feture_one as content_subtitle',
            ])
                ->where('id', 6)
                ->first();

            $citation_library = CitationLibrary::all();

            // Merge data to create a single response
            $data = [
                'header_content'   => $header_content,
                'citation_library' => $citation_library,
            ];

            return jsonResponse(
                true,
                'Scientific Citation retrieved successfully !!',
                200,
                $data
            );
        } catch (\Exception $e) {
            return jsonErrorResponse(
                'Something went wrong while retrieving Scientific Citation',
                500,
                [$e->getMessage()]
            );
        }
    }
    /**
     * Retrieve all scientific Insights.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function scientificInsights()
    {
        try {
            $header_content =
            CMS::select([
                'title',
                'subtitle',
            ])
                ->where('id', 7)
                ->first();

            $scientificInsights = ScientificInsight::select([
                'id',
                'title',
                'subtitle',
            ])
                ->latest()
                ->get();

            // Merge data to create a single response
            $data = [
                'header_content'     => $header_content,
                'scientificInsights' => $scientificInsights,
            ];

            return jsonResponse(
                true,
                'scientific Insights retrieved successfully !!',
                200,
                $data
            );
        } catch (\Exception $e) {
            return jsonErrorResponse(
                'Something went wrong while retrieving scientific Insights',
                500,
                [$e->getMessage()]
            );
        }
    }
    /**
     * Retrieve all get In Touch.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getInTouch()
    {
        try {
            $get_in_touch =
            CMS::select([
                'title',
                'subtitle',
                'feture_one as button_text',
            ])
                ->where('id', 8)
                ->first();

            return jsonResponse(
                true,
                'Get in touch retrieved successfully !!',
                200,
                $get_in_touch
            );
        } catch (\Exception $e) {
            return jsonErrorResponse(
                'Something went wrong while retrieving Get in touch',
                500,
                [$e->getMessage()]
            );
        }
    }
    /**
     * Retrieve all contact Us.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function contactUs()
    {
        try {
            $header_content =
            CMS::select([
                'title as page_title',
                'subtitle as page_subtitle',
                'feture_one as content_title',
            ])
                ->where('id', 9)
                ->first();

            $contact_us_info = ContactInfo::all();

            // Merge data to create a single response
            $data = [
                'header_content'  => $header_content,
                'contact_us_info' => $contact_us_info,
            ];

            return jsonResponse(
                true,
                'Contact Us info retrieved successfully !!',
                200,
                $data
            );
        } catch (\Exception $e) {
            return jsonErrorResponse(
                'Something went wrong while retrieving Contact Us info',
                500,
                [$e->getMessage()]
            );
        }
    }

    /**
     * Retrieve all contact Us.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function researchProduct()
    {
        try {
            $research_products = ResearchTypeProduct::with('product:id,title,image')
                ->latest()
                ->get();

            if ($research_products->isEmpty()) {
                return jsonErrorResponse(
                    'No products found!',
                    404,
                    []
                );
            }

            // Prepare data for response
            $data = $research_products->map(function ($research_product) {
                return [
                    'product_id' => $research_product->product_id,
                    'title'      => $research_product->product->title,
                    'image'      => $research_product->product->image,
                ];
            });

            return jsonResponse(
                true,
                'ResearchTypeProducts retrieved successfully!',
                200,
                $data
            );

        } catch (\Exception $e) {
            return jsonErrorResponse(
                'Something went wrong while retrieving ResearchTypeProducts',
                500,
                [$e->getMessage()]
            );
        }
    }

    /**
     * Retrieve all latest product.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function latestProduct(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 5);

            if (! is_numeric($perPage) || $perPage <= 0) {
                return jsonErrorResponse(
                    'Invalid per_page parameter. Please provide a positive integer.',
                    400,
                    []
                );
            }

            $products = Product::latest()
                ->select('id', 'title', 'image')
                ->paginate($perPage);

            if ($products->isEmpty()) {
                return jsonResponse(true,
                    'No products found!',
                    200,
                    []
                );
            }

            return jsonResponse(
                true,
                'Latest Products retrieved successfully!',
                200,
                $products
            );

        } catch (\Exception $e) {
            return jsonErrorResponse(
                'Something went wrong while retrieving latest products',
                500,
                [$e->getMessage()]
            );
        }
    }

}
