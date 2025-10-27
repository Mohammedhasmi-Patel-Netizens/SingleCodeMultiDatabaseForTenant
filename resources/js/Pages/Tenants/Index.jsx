import { useForm, usePage } from "@inertiajs/react";

export default function Tenants() {
  const { tenants, flash } = usePage().props;
  const { data, setData, post, processing, errors, reset } = useForm({
    name: "",
  });

  const handleSubmit = (e) => {
    e.preventDefault();
    post("/tenants", {
      onSuccess: () => reset("name"),
    });
  };

  return (
    <div className="p-6 max-w-4xl mx-auto">
      <h1 className="text-2xl font-bold mb-6">Tenants</h1>

      {/* Create Form */}
      <form onSubmit={handleSubmit} className="mb-6 space-y-3">
        <div>
          <input
            type="text"
            placeholder="Enter Tenant Name"
            value={data.name}
            onChange={(e) => setData("name", e.target.value)}
            className="border rounded-md p-2 w-full"
          />
          {errors.name && (
            <p className="text-red-600 text-sm mt-1">{errors.name}</p>
          )}
        </div>

        <button
          type="submit"
          disabled={processing}
          className="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
        >
          {processing ? "Creating..." : "Create Tenant"}
        </button>
      </form>

      {/* Success Message */}
      {flash?.success && (
        <div className="bg-green-100 text-green-800 p-2 rounded mb-4">
          {flash.success}
        </div>
      )}

      {/* Error Message */}
      {flash?.error && (
        <div className="bg-red-100 text-red-800 p-2 rounded mb-4">
          {flash.error}
        </div>
      )}

      {/* Tenant List */}
      <table className="w-full border-collapse">
        <thead>
          <tr className="bg-gray-100 border-b">
            <th className="text-left p-2">#</th>
            <th className="text-left p-2">Name</th>
            <th className="text-left p-2">Database Name</th>
            <th className="text-left p-2">Created At</th>
          </tr>
        </thead>
        <tbody>
          {tenants.map((t, index) => (
            <tr key={t.id} className="border-b hover:bg-gray-50">
              <td className="p-2">{index + 1}</td>
              <td className="p-2">{t.name}</td>
              <td className="p-2 text-gray-600">{t.db_name}</td>
              <td className="p-2 text-gray-500">
                {new Date(t.created_at).toLocaleString()}
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
