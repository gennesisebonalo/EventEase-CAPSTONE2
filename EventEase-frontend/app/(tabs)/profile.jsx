import React, { useCallback, useState } from "react";
import { View, Text, ScrollView, Image, TouchableOpacity } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { Ionicons } from "@expo/vector-icons";
import { useRouter, useFocusEffect } from "expo-router";
import AsyncStorage from "@react-native-async-storage/async-storage";

export default function Profile() {
  const router = useRouter();
  const [user, setUser] = useState(null);

  useFocusEffect(
    useCallback(() => {
      let isActive = true;
      const loadUser = async () => {
        try {
          const storedUser = await AsyncStorage.getItem("user");
          if (storedUser && isActive) {
            setUser(JSON.parse(storedUser));
          }
        } catch (error) {
          console.log("Error loading user:", error);
        }
      };
      loadUser();
      return () => {
        isActive = false;
      };
    }, [])
  );

  return (
    <SafeAreaView style={{ flex: 1, backgroundColor: "#4A56E2" }}>
      {/* Header */}
      <View
        style={{
          padding: 16,
          backgroundColor: "#4A56E2",
          flexDirection: "row",
          justifyContent: "space-between",
          alignItems: "center",
        }}
      >
        <Text style={{ fontSize: 24, fontWeight: "bold", color: "white" }}>
          Profile
        </Text>
        <TouchableOpacity>
          <Ionicons name="settings-outline" size={24} color="white" />
        </TouchableOpacity>
      </View>

      {/* Content */}
      <View
        style={{
          flex: 1,
          backgroundColor: "white",
          borderTopLeftRadius: 30,
          borderTopRightRadius: 30,
        }}
      >
        <ScrollView style={{ padding: 16 }}>
          {/* Profile Header */}
          <View
            style={{ alignItems: "center", marginTop: 20, marginBottom: 30 }}
          >
            <Image
              source={
                user?.profilePic
                  ? { uri: user.profilePic }
                  : require("../../assets/images/profile-pic.png")
              }
              style={{ width: 80, height: 80, borderRadius: 40, marginBottom: 10 }}
            />
            <Text style={{ fontSize: 20, fontWeight: "bold" }}>
              {user ? user.name : "Loading..."}
            </Text>
            <Text style={{ color: "#666", fontSize: 12 }}>
              {user ? user.email : ""}
            </Text>
            
            {/* Bio Information */}
            {user?.bio && (
              <View style={{ marginTop: 10, paddingHorizontal: 20 }}>
                <Text style={{ color: "#666", fontSize: 14, textAlign: "center", fontStyle: "italic" }}>
                  "{user.bio}"
                </Text>
              </View>
            )}
            
            {/* Education Information */}
            {user?.educationLevel && (
              <View style={{ marginTop: 15, paddingHorizontal: 20 }}>
                <View style={{ 
                  backgroundColor: "#F5F5F5", 
                  padding: 15, 
                  borderRadius: 10,
                  alignItems: "center"
                }}>
                  <Text style={{ fontSize: 16, fontWeight: "bold", color: "#4A56E2", marginBottom: 5 }}>
                    {user.educationLevel}
                  </Text>
                  
                  {user.section && (
                    <Text style={{ color: "#666", fontSize: 14 }}>
                      Section: {user.section}
                    </Text>
                  )}
                  
                  {user.strand && (
                    <Text style={{ color: "#666", fontSize: 14 }}>
                      Strand: {user.strand}
                    </Text>
                  )}
                  
                  {user.department && (
                    <Text style={{ color: "#666", fontSize: 14 }}>
                      Department: {user.department}
                    </Text>
                  )}
                </View>
              </View>
            )}
          </View>

          {/* Profile Actions */}
          <View
            style={{
              flexDirection: "row",
              gap: 10,
              marginBottom: 25,
              paddingHorizontal: 20,
            }}
          >
            <TouchableOpacity
              onPress={() => router.push("/edit-profile")}
              style={{
                flex: 1,
                backgroundColor: "#F5F5F5",
                padding: 12,
                borderRadius: 8,
                alignItems: "center",
              }}
            >
              <Text style={{ color: "#4A56E2", fontWeight: "bold" }}>
                Edit Profile
              </Text>
            </TouchableOpacity>
            <TouchableOpacity
              style={{
                flex: 1,
                backgroundColor: "#4A56E2",
                padding: 12,
                borderRadius: 8,
                alignItems: "center",
              }}
            >
              <Text style={{ color: "white", fontWeight: "bold" }}>
                Share Profile
              </Text>
            </TouchableOpacity>
          </View>

          {/* Contact Information */}
          <View style={{ marginBottom: 30 }}>
            <View
              style={{
                flexDirection: "row",
                alignItems: "center",
                marginBottom: 20,
              }}
            >
              <View
                style={{
                  width: 40,
                  height: 40,
                  backgroundColor: "#F5F5F5",
                  borderRadius: 20,
                  justifyContent: "center",
                  alignItems: "center",
                  marginRight: 15,
                }}
              >
                <Ionicons name="mail-outline" size={20} color="#666" />
              </View>
              <View style={{ flex: 1 }}>
                <Text style={{ color: "#666" }}>
                  {user ? user.email : "No email"}
                </Text>
                <Text style={{ fontSize: 12, color: "#999" }}>
                  Emails sent to this address will be received
                </Text>
                <Text style={{ fontSize: 12, color: "#4A56E2" }}>
                  Primary Email
                </Text>
              </View>
              <TouchableOpacity>
                <Ionicons name="pencil-outline" size={20} color="#666" />
              </TouchableOpacity>
            </View>
          </View>

          {/* Event History */}
          <View>
            <Text style={{ fontSize: 20, fontWeight: "bold", marginBottom: 15 }}>
              Event History
            </Text>
            {/* Example Events */}
            <View style={{ gap: 15 }}>
              <TouchableOpacity
                style={{ flexDirection: "row", alignItems: "center" }}
              >
                <Image
                  source={require("../../assets/images/event1.png")}
                  style={{
                    width: 60,
                    height: 60,
                    borderRadius: 8,
                    marginRight: 15,
                  }}
                />
                <View>
                  <Text style={{ fontSize: 14, color: "#666" }}>
                    Wed, Dec 22, 5:00 PM
                  </Text>
                  <Text style={{ fontSize: 14 }}>
                    The future of work is now
                  </Text>
                </View>
              </TouchableOpacity>
            </View>
          </View>

          {/* Action Buttons */}
          <View
            style={{
              flexDirection: "row",
              gap: 10,
              marginTop: 30,
              marginBottom: 20,
              paddingHorizontal: 20,
            }}
          >
            <TouchableOpacity
              onPress={() => router.push("/attendance")}
              style={{
                flex: 1,
                backgroundColor: "#4A56E2",
                padding: 12,
                borderRadius: 8,
                alignItems: "center",
              }}
            >
              <Text style={{ color: "white", fontWeight: "bold" }}>
                Attendance
              </Text>
            </TouchableOpacity>

            <TouchableOpacity
              style={{
                flex: 1,
                backgroundColor: "#F5F5F5",
                padding: 12,
                borderRadius: 8,
                alignItems: "center",
              }}
              onPress={async () => {
                await AsyncStorage.clear();
                router.replace("/(auth)/sign-in");
              }}
            >
              <Text style={{ color: "#666", fontWeight: "bold" }}>Log out</Text>
            </TouchableOpacity>
          </View>
        </ScrollView>
      </View>
    </SafeAreaView>
  );
}
