<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SidebarController extends Controller
{
    public function sidebar()
    {
        // Ambil data kategori
        $categories = $this->getCategories();

        // Ambil data organisasi
        $organizations = $this->getOrganizations();

        return view('org', compact('categories', 'organizations'));
    }

    private function getOrganizationList()
    {
        $response = Http::retry(3, 500)->get('https://ckan.surabaya.go.id/api/3/action/organization_list');
        
        if ($response->successful()) {
            return $response->json()['result'];
        }

        // Jika response gagal, kembalikan array kosong
        return [];
    }

    private function getOrganizationDetail($organizationId)
    {
        $response = Http::retry(3, 500)->get("http://ckan.surabaya.go.id/api/3/action/organization_show?id={$organizationId}");

        if ($response->successful()) {
            return $response->json()['result'];
        }

        // Jika response gagal, kembalikan null
        return null;
    }

    private function getOrganizations()
    {
        $organizationIds = $this->getOrganizationList();
        $organizationCounts = [];

        foreach ($organizationIds as $organizationId) {
            $organizationDetail = $this->getOrganizationDetail($organizationId);

            if ($organizationDetail) {
                $organizationTitle = $organizationDetail['title'];
                $packageCount = $organizationDetail['package_count'];

                $organizationCounts[$organizationTitle] = $packageCount;
            }
        }

        arsort($organizationCounts);
        return $organizationCounts;
    }

    private function getGroupList()
    {
        $groupListResponse = Http::retry(3, 500)->get('https://ckan.surabaya.go.id/api/3/action/group_list');
        
        if ($groupListResponse->successful()) {
            return $groupListResponse->json()['result'];
        }

        // Jika response gagal, kembalikan array kosong
        return [];
    }

    private function getGroupShow($groupId)
    {
        $groupDetailResponse = Http::retry(3, 500)->get("http://ckan.surabaya.go.id/api/3/action/group_show?id={$groupId}");

        if ($groupDetailResponse->successful()) {
            return $groupDetailResponse->json()['result'];
        }

        // Jika response gagal, kembalikan null
        return null;
    }

    private function getCategories()
    {
        $groupIds = $this->getGroupList();
        $categoryCounts = [];

        foreach ($groupIds as $groupId) {
            $group = $this->getGroupShow($groupId);

            if ($group) {
                $categoryTitle = $group['display_name'];
                $packageCount = $group['package_count'];

                // Gunakan display_name dan package_count dari response
                $categoryCounts[$categoryTitle] = $packageCount;
            }
        }

        arsort($categoryCounts);
        return $categoryCounts;
    }
}