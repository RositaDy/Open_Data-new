<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ValidateController extends Controller
{
    private const API_BASE_URL = 'https://ckan.surabaya.go.id/api/3/action/';
    private const ITEMS_PER_PAGE = 10;

    private function formatDateTime($timestamp)
    {
        return $timestamp ? date("Y-m-d H:i:s", strtotime($timestamp)) : 'Data tidak ditemukan';
    }

    private function fetchCategories()
    {
        $categories = [];
        $categoryResponse = Http::retry(3, 5000)->get(self::API_BASE_URL . 'group_list');
        if ($categoryResponse->successful()) {
            $categoryIds = $categoryResponse->json()['result'];
            foreach ($categoryIds as $categoryId) {
                $detailResponse = Http::retry(3, 5000)->get(self::API_BASE_URL . 'group_show?id=' . $categoryId);
                if ($detailResponse->successful()) {
                    $detailData = $detailResponse->json()['result'];
                    $categories[] = [
                        'name' => $detailData['name'],
                        'title' => $detailData['title']
                    ];
                }
            }
        }
        return $categories;
    }

    private function fetchOrganizations()
    {
        $organizations = [];
        $organizationResponse = Http::retry(3, 5000)->get(self::API_BASE_URL . 'organization_list');
        if ($organizationResponse->successful()) {
            $organizationIds = $organizationResponse->json()['result'];
            foreach ($organizationIds as $organizationId) {
                $detailResponse = Http::retry(3, 5000)->get(self::API_BASE_URL . 'organization_show?id=' . $organizationId);
                if ($detailResponse->successful()) {
                    $detailData = $detailResponse->json()['result'];
                    $organizations[] = [
                        'name' => $detailData['name'],
                        'title' => $detailData['title']
                    ];
                }
            }
        }
        return $organizations;
    }

    public function index(Request $request)
    {
        $page = $request->input('page', 1);
        $offset = ($page - 1) * self::ITEMS_PER_PAGE;
        $packageDetails = [];
        $pagination = [];
        $categories = $this->fetchCategories();
        $organizations = $this->fetchOrganizations();

        try {
            $response = Http::retry(3, 5000)->get(self::API_BASE_URL . 'package_list');

            if ($response->successful()) {
                $data = $response->json();
                $totalData = count($data['result']);
                $totalPages = ceil($totalData / self::ITEMS_PER_PAGE);
                $pagination = range(1, $totalPages);
                $packages = array_slice($data['result'], $offset, self::ITEMS_PER_PAGE);

                foreach ($packages as $package) {
                    $detailResponse = Http::get(self::API_BASE_URL . 'package_show?id=' . $package);

                    if ($detailResponse->successful()) {
                        $detailData = $detailResponse->json()['result'];
                        $packageId = $detailData['name'] ?? 'ID data tidak ditemukan';

                        $packageDetails[$packageId] = [
                            'dateCreated' => $this->formatDateTime($detailData['metadata_created'] ?? null),
                            'dateModified' => $this->formatDateTime($detailData['metadata_modified'] ?? null),
                            'id' => $packageId,
                            'title' => $detailData['title'] ?? 'Data tidak memiliki judul',
                            'notes' => $detailData['notes'] ?? 'No Description',
                            'nama organisasi' => $detailData['organization']['title'] ?? 'No Organization',
                            'nama kategori' => $detailData['groups'][0]['title'] ?? 'No Category',
                            'resources' => $detailData['resources'] ?? []
                        ];
                    }
                }

                $isSearching = false;
                $searchQuery = '';

                return view('validasi', compact('packageDetails', 'pagination', 'page', 'totalData', 'isSearching', 'searchQuery', 'categories', 'organizations'));
            } else {
                throw new \Exception("Failed to fetch package list from Surabaya Open Data API.");
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function searchPackages(Request $request)
    {
        $query = $request->input('q', '');
        $category = $request->input('category', '');
        $organization = $request->input('organization', '');
        $page = $request->input('page', 1);
        $offset = ($page - 1) * self::ITEMS_PER_PAGE;
        $packageDetails = [];
        $pagination = [];
        $categories = $this->fetchCategories();
        $organizations = $this->fetchOrganizations();

        try {
            $searchParams = [];
            if ($query) {
                $searchParams[] = "title:$query";
            }
            if ($category) {
                $searchParams[] = "groups:$category";
            }
            if ($organization) {
                $searchParams[] = "organization:$organization";
            }
            $searchString = implode(' AND ', $searchParams);

            $searchResponse = Http::retry(3, 5000)->get(self::API_BASE_URL . "package_search?q=$searchString");

            if ($searchResponse->successful()) {
                $searchData = $searchResponse->json();
                $totalData = $searchData['result']['count'];
                $totalPages = ceil($totalData / self::ITEMS_PER_PAGE);
                $pagination = range(1, $totalPages);
                $packages = array_slice($searchData['result']['results'], $offset, self::ITEMS_PER_PAGE);

                foreach ($packages as $package) {
                    $packageDetails[] = [
                        'dateCreated' => $this->formatDateTime($package['metadata_created'] ?? null),
                        'dateModified' => $this->formatDateTime($package['metadata_modified'] ?? null),
                        'id' => $package['name'] ?? 'ID data tidak ditemukan',
                        'title' => $package['title'] ?? 'Data tidak memiliki judul',
                        'notes' => $package['notes'] ?? 'No Description',
                        'nama organisasi' => $package['organization']['title'] ?? 'No Organization',
                        'nama kategori' => $package['groups'][0]['title'] ?? 'No Category'
                    ];
                }

                $isSearching = true;
                $searchQuery = $query;

                return view('validasi', compact('packageDetails', 'pagination', 'page', 'totalData', 'isSearching', 'searchQuery', 'categories', 'organizations'));
            } else {
                throw new \Exception("Failed to fetch data from Surabaya Open Data API.");
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
