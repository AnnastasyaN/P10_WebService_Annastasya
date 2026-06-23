<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Info(title: "Webservice API", version: "1.0.0")]
#[OA\Schema(
    schema: "Customer",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "integer"),
        new OA\Property(property: "name", type: "string"),
        new OA\Property(property: "email", type: "string"),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class CustomerController extends Controller
{
    #[OA\Get(
        path: "/api/customers",
        summary: "Get all customers",
        tags: ["Customers"],
        responses: [
            new OA\Response(response: 200, description: "List of customers", content: new OA\JsonContent(type: "array", items: new OA\Items(ref: "#/components/schemas/Customer")))
        ]
    )]
    public function index()
    {
        return Customer::all();
    }

    #[OA\Get(
        path: "/api/customers/{id}",
        summary: "Get a customer by ID",
        tags: ["Customers"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Customer found", content: new OA\JsonContent(ref: "#/components/schemas/Customer")),
            new OA\Response(response: 404, description: "Customer not found")
        ]
    )]
    public function show($id)
    {
        return Customer::findOrFail($id);
    }

    #[OA\Post(
        path: "/api/customers",
        summary: "Create a new customer",
        tags: ["Customers"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "email", type: "string"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Customer created", content: new OA\JsonContent(ref: "#/components/schemas/Customer"))
        ]
    )]
    public function store(Request $request)
    {
        return Customer::create($request->all());
    }

    #[OA\Put(
        path: "/api/customers/{id}",
        summary: "Update an existing customer",
        tags: ["Customers"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "email", type: "string"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Customer updated", content: new OA\JsonContent(ref: "#/components/schemas/Customer")),
            new OA\Response(response: 404, description: "Customer not found")
        ]
    )]
    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->update($request->all());

        return $customer;
    }

    #[OA\Delete(
        path: "/api/customers/{id}",
        summary: "Delete a customer",
        tags: ["Customers"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Customer deleted", content: new OA\JsonContent(properties: [new OA\Property(property: "message", type: "string")])),
            new OA\Response(response: 404, description: "Customer not found")
        ]
    )]
    public function destroy($id)
    {
        Customer::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Deleted'
        ]);
    }
}
