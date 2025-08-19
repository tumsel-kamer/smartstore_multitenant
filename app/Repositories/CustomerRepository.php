<?php

namespace App\Repositories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerRepository
{
    /**
     * Get all customers with optional filters and pagination.
     *
     * @param array $filters
     * @param int $perPage
     * @param string $sortBy
     * @param string $sortOrder
     * @return LengthAwarePaginator
     */
    public function getAllCustomers(array $filters = [], int $perPage = 15, string $sortBy = 'created_at', string $sortOrder = 'desc'): LengthAwarePaginator
    {
        $query = Customer::query()->with(['group', 'assignedTo']);

        // Apply search filter
        if (isset($filters['search']) && !empty($filters['search'])) {
            $query->search($filters['search']);
        }

        // Apply type filter
        if (isset($filters['type']) && !empty($filters['type'])) {
            $query->ofType($filters['type']);
        }

        // Apply status filter
        if (isset($filters['status']) && !empty($filters['status'])) {
            $query->withStatus($filters['status']);
        }

        // Apply group filter
        if (isset($filters['group']) && !empty($filters['group'])) {
            $query->inGroup($filters['group']);
        }

        // Apply sorting
        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($perPage);
    }

    /**
     * Find a customer by ID.
     *
     * @param int $id
     * @return Customer|null
     */
    public function findCustomerById(int $id): ?Customer
    {
        return Customer::with([
            'group',
            'assignedTo',
            'contacts',
            'interactions' => function ($query) {
                $query->with('user')->latest()->limit(10);
            },
            'documents' => function ($query) {
                $query->with('uploadedBy')->latest();
            }
        ])->find($id);
    }
    public function getWithStats($filters = [])
    {
        return Customer::with(['group', 'assignedTo'])
            ->withCount(['orders', 'interactions', 'documents'])
            ->filter($filters)
            ->paginate(15);

    }
    
    public function findWithRelations($id)
    {
        return Customer::with([
            'group', 
            'assignedTo',
            'contacts',
            'interactions.user',
            'documents.uploadedBy'
        ])->findOrFail($id);
    }
}