import { BarChart3, FileText, TrendingUp, Users } from "lucide-react";

import { useQuery } from "@tanstack/react-query";

/**
 * Overview Route - Dashboard home/overview page
 */
export default function Overview() {
  const userData = window.themeBoilerplateData?.user || {};

  // Example: Fetch dashboard stats from WordPress REST API
  const { data: stats, isLoading } = useQuery({
    queryKey: ["dashboard-stats"],
    queryFn: async () => {
      const response = await fetch(window.themeBoilerplateData.restUrl + "dashboard/stats", {
        headers: {
          "X-WP-Nonce": window.themeBoilerplateData.nonce,
        },
      });

      if (!response.ok) {
        // Return fallback data if API fails
        return {
          posts: 0,
          comments: 0,
          user: userData,
        };
      }

      return response.json();
    },
  });

  const cards = [
    {
      title: "Total Posts",
      value: stats?.posts || 0,
      icon: FileText,
      color: "bg-blue-500",
    },
    {
      title: "Comments",
      value: stats?.comments || 0,
      icon: Users,
      color: "bg-green-500",
    },
    {
      title: "Analytics",
      value: "Coming Soon",
      icon: BarChart3,
      color: "bg-purple-500",
    },
    {
      title: "Growth",
      value: "Coming Soon",
      icon: TrendingUp,
      color: "bg-orange-500",
    },
  ];

  return (
    <div>
      <div className="mb-8">
        <h1 className="mb-2 text-3xl font-bold">Welcome back, {userData.name || "User"}!</h1>
        <p className="text-gray-600">Here's what's happening with your site today.</p>
      </div>

      {/* Stats Cards */}
      <div className="mb-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
        {cards.map((card, index) => {
          const Icon = card.icon;
          return (
            <div
              key={index}
              className="rounded-lg bg-white p-6 shadow transition-shadow hover:shadow-lg"
            >
              <div className="mb-4 flex items-center justify-between">
                <h3 className="text-sm font-medium text-gray-600">{card.title}</h3>
                <div className={`${card.color} rounded-lg p-2`}>
                  <Icon className="h-5 w-5 text-white" />
                </div>
              </div>
              <p className="text-2xl font-bold">{isLoading ? "..." : card.value}</p>
            </div>
          );
        })}
      </div>

      {/* Recent Activity */}
      <div className="rounded-lg bg-white p-6 shadow">
        <h2 className="mb-4 text-xl font-bold">Recent Activity</h2>
        <div className="space-y-4">
          <div className="flex items-start gap-4 rounded-lg bg-gray-50 p-4">
            <div className="rounded-lg bg-blue-100 p-2">
              <FileText className="h-5 w-5 text-blue-600" />
            </div>
            <div className="flex-1">
              <p className="font-medium">Dashboard Overview</p>
              <p className="text-sm text-gray-600">
                This is your React-powered dashboard with instant page transitions!
              </p>
              <p className="mt-2 text-xs text-gray-500">Just now</p>
            </div>
          </div>

          <div className="flex items-start gap-4 rounded-lg bg-gray-50 p-4">
            <div className="rounded-lg bg-green-100 p-2">
              <TrendingUp className="h-5 w-5 text-green-600" />
            </div>
            <div className="flex-1">
              <p className="font-medium">Theme Activated</p>
              <p className="text-sm text-gray-600">
                Theme Boilerplate with Vite + React + HMR is now active
              </p>
              <p className="mt-2 text-xs text-gray-500">Today</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
