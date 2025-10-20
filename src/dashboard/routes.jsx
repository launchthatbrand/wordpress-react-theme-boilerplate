import ErrorPage from "@/dashboard/pages/error/Error";
import Home from "@/dashboard/pages/home/index";
import { createHashRouter } from "react-router-dom";

export const router = createHashRouter([
  {
    path: "/",
    element: <Home />,
    // errorElement: <ErrorPage />,
  },
]);
