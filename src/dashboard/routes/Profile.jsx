import { Calendar, Mail, Shield, User } from "lucide-react";

/**
 * Profile Route - User profile page
 */
export default function Profile() {
  const userData = window.themeBoilerplateData?.user || {};

  const infoItems = [
    {
      label: "Name",
      value: userData.name || "Not set",
      icon: User,
    },
    {
      label: "Email",
      value: userData.email || "Not set",
      icon: Mail,
    },
    {
      label: "Role",
      value: userData.role || "subscriber",
      icon: Shield,
    },
    {
      label: "User ID",
      value: userData.id || "N/A",
      icon: Calendar,
    },
  ];

  return (
    <div>
      <div className="mb-8">
        <h1 className="mb-2 text-3xl font-bold">Profile</h1>
        <p className="text-gray-600">Manage your account information</p>
      </div>

      <div className="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {/* Profile Card */}
        <div className="lg:col-span-1">
          <div className="rounded-lg bg-white p-6 shadow">
            <div className="flex flex-col items-center">
              {userData.avatar && (
                <img
                  src={userData.avatar}
                  alt={userData.name}
                  className="mb-4 h-24 w-24 rounded-full"
                />
              )}
              <h2 className="mb-1 text-xl font-bold">{userData.name}</h2>
              <p className="mb-4 text-sm text-gray-600">{userData.email}</p>
              <span className="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800">
                {userData.role || "User"}
              </span>
            </div>
          </div>
        </div>

        {/* Info Card */}
        <div className="lg:col-span-2">
          <div className="rounded-lg bg-white p-6 shadow">
            <h2 className="mb-6 text-xl font-bold">Account Information</h2>
            <div className="space-y-4">
              {infoItems.map((item, index) => {
                const Icon = item.icon;
                return (
                  <div key={index} className="flex items-center gap-4 rounded-lg bg-gray-50 p-4">
                    <div className="rounded-lg bg-blue-100 p-3">
                      <Icon className="h-5 w-5 text-blue-600" />
                    </div>
                    <div className="flex-1">
                      <p className="text-sm text-gray-600">{item.label}</p>
                      <p className="font-medium">{item.value}</p>
                    </div>
                  </div>
                );
              })}
            </div>

            <div className="mt-6 rounded-lg border border-blue-200 bg-blue-50 p-4">
              <p className="text-sm text-blue-800">
                <strong>Note:</strong> To edit your profile information, please use the WordPress
                admin dashboard.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
